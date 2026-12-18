<?php

use Filament\Actions\Testing\TestAction;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use JeffersonGoncalves\Filament\Carve\Tests\Fixtures\CarveForm;
use JeffersonGoncalves\Filament\Carve\Tests\Fixtures\CarvePost;
use Livewire\Livewire;

it('renders the editor with the preview action', function () {
    $preview = TestAction::make('carvePreview')->schemaComponent('body');

    $livewire = Livewire::test(CarveForm::class)
        ->assertSee('Preview')
        ->fillForm(['body' => 'Some *bold* text'])
        ->mountAction($preview)
        ->assertActionMounted($preview);

    expect($livewire->instance()->form->getFlatFields()['body']->renderPreview())
        ->toContain('<strong>bold</strong>');
});

it('validates the source against the preset', function () {
    Livewire::test(CarveForm::class)
        ->fillForm(['body' => '# Heading'])
        ->call('save')
        ->assertHasFormErrors(['body']);
});

it('previews a Carve 0.2 document in the editor', function () {
    $source = "Arrows --> <==> <=> as text.\n\n|= Name |= Qty |\n| Apples | 3 |\n\n```text\n<=>\n```";
    $form = Livewire::test(CarveForm::class)->fillForm(['body' => $source]);

    expect($form->instance()->form->getFlatFields()['body']->renderPreview())
        ->toContain('<p>Arrows → ⇔ &lt;=&gt; as text.</p>')
        ->toContain('<th scope="col">Name</th>')
        ->toContain('<td>Apples</td>')
        ->toContain('<pre><code class="language-text">&lt;=&gt;');
});

it('hydrates validates previews and saves an AsCarve attribute as source', function () {
    Schema::create('carve_posts', function (Blueprint $table) {
        $table->id();
        $table->text('body')->nullable();
    });
    $record = CarvePost::create(['body' => 'Some *bold* text']);
    $preview = TestAction::make('carvePreview')->schemaComponent('body');

    $livewire = Livewire::test(CarveForm::class, ['record' => $record])->assertSchemaStateSet(['body' => 'Some *bold* text'], 'form')
        ->mountAction($preview)
        ->assertActionMounted($preview);

    expect($livewire->instance()->form->getFlatFields()['body']->renderPreview())
        ->toContain('<strong>bold</strong>')->not->toContain('&lt;strong&gt;');

    $livewire->unmountAction()
        ->fillForm(['body' => 'Edited /italic/ text'])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($record->fresh()->getRawOriginal('body'))->toBe('Edited /italic/ text');
});
