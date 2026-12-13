<?php

use App\Models\DownloadableForm;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;

it('allows admins to upload forms that appear on the welcome page', function () {
    $this->actingAs(User::factory()->create([
        'role' => 'admin',
        'email_verified_at' => now(),
    ]));

    $response = $this->post(route('admin.forms.store'), [
        'title' => 'Domain User Form',
        'category' => 'it',
        'file' => UploadedFile::fake()->create('domain-user-form.pdf', 10, 'application/pdf'),
    ]);

    $form = DownloadableForm::query()->firstOrFail();
    $filePath = public_path('forms/'.$form->file_path);

    try {
        $response->assertRedirect(route('admin.forms.index'));
        $this->assertFileExists($filePath);
        $this->assertDatabaseHas('downloadable_forms', [
            'title' => 'Domain User Form',
            'category' => 'it',
        ]);
        $this->get(route('welcome.page'))
            ->assertOk()
            ->assertSee('Domain User Form')
            ->assertSee('IT Department forms')
            ->assertDontSee('Client hostname:')
            ->assertDontSee('Your IP address:');

        $this->delete(route('admin.forms.destroy', $form))
            ->assertRedirect(route('admin.forms.index'));

        $this->assertDatabaseMissing('downloadable_forms', ['id' => $form->id]);
        $this->assertFileDoesNotExist($filePath);
    } finally {
        File::delete($filePath);
    }
});

it('paginates forms eight at a time using a separate page parameter', function () {
    foreach (range(1, 9) as $number) {
        DownloadableForm::query()->create([
            'title' => 'Test Form '.$number,
            'file_path' => 'test-form-'.$number.'.pdf',
        ]);
    }

    $this->get(route('welcome.page'))
        ->assertOk()
        ->assertSee('Test Form 1')
        ->assertSee('Test Form 8')
        ->assertDontSee('Test Form 9')
        ->assertSee('operationFormsPage=2');

    $this->get(route('welcome.page', ['operationFormsPage' => 2, 'formCategory' => 'operation']))
        ->assertOk()
        ->assertSee('Test Form 9')
        ->assertDontSee('Test Form 1');
});

it('keeps forms in their selected category on the welcome page', function () {
    DownloadableForm::query()->create([
        'title' => 'Operations Checklist',
        'file_path' => 'operations-checklist.pdf',
        'category' => 'operation',
    ]);
    DownloadableForm::query()->create([
        'title' => 'IT Access Request',
        'file_path' => 'it-access-request.pdf',
        'category' => 'it',
    ]);
    DownloadableForm::query()->create([
        'title' => 'HR Leave Request',
        'file_path' => 'hr-leave-request.pdf',
        'category' => 'hr',
    ]);

    $this->get(route('welcome.page', ['formCategory' => 'it']))
        ->assertOk()
        ->assertSee('Operation Department forms')
        ->assertSee('IT Department forms')
        ->assertSee('HR Department forms')
        ->assertSee('IT Access Request')
        ->assertSee('data-category="it"', false)
        ->assertSee('aria-selected="true"', false);
});

it('paginates each form category independently', function () {
    foreach (range(1, 9) as $number) {
        DownloadableForm::query()->create([
            'title' => 'IT Category Form '.$number,
            'file_path' => 'it-category-form-'.$number.'.pdf',
            'category' => 'it',
        ]);
        DownloadableForm::query()->create([
            'title' => 'HR Category Form '.$number,
            'file_path' => 'hr-category-form-'.$number.'.pdf',
            'category' => 'hr',
        ]);
    }

    $this->get(route('welcome.page', ['formCategory' => 'it']))
        ->assertOk()
        ->assertSee('itFormsPage=2');

    $this->get(route('welcome.page', ['formCategory' => 'it', 'itFormsPage' => 2]))
        ->assertOk()
        ->assertSee('IT Category Form 9')
        ->assertSee('hrFormsPage=2')
        ->assertDontSee('operationFormsPage=2');
});

it('paginates forms in the admin panel eight at a time', function () {
    $this->actingAs(User::factory()->create([
        'role' => 'admin',
        'email_verified_at' => now(),
    ]));

    foreach (range(1, 9) as $number) {
        DownloadableForm::query()->create([
            'title' => 'Admin Form '.$number,
            'file_path' => 'admin-form-'.$number.'.pdf',
            'category' => 'hr',
        ]);
    }

    $this->get(route('admin.forms.index'))
        ->assertOk()
        ->assertSee('Admin Form 1')
        ->assertSee('Admin Form 8')
        ->assertDontSee('Admin Form 9')
        ->assertSee('formsAdminPage=2');

    $this->get(route('admin.forms.index', ['formsAdminPage' => 2]))
        ->assertOk()
        ->assertSee('Admin Form 9')
        ->assertDontSee('Admin Form 1');
});

it('allows admins to edit a form and replace its file', function () {
    $this->actingAs(User::factory()->create([
        'role' => 'admin',
        'email_verified_at' => now(),
    ]));

    $formsDirectory = public_path('forms');
    File::ensureDirectoryExists($formsDirectory);
    $oldFilePath = $formsDirectory.'/existing-form.pdf';
    File::put($oldFilePath, 'existing file');

    $form = DownloadableForm::query()->create([
        'title' => 'Old Form Name',
        'file_path' => 'existing-form.pdf',
        'category' => 'operation',
    ]);

    try {
        $this->get(route('admin.forms.index'))
            ->assertOk()
            ->assertSee(route('admin.forms.edit', $form));

        $this->get(route('admin.forms.edit', $form))
            ->assertOk()
            ->assertSee('Old Form Name')
            ->assertSee('Replace file (optional)');

        $this->put(route('admin.forms.update', $form), [
            'title' => 'Updated Form Name',
            'category' => 'hr',
        ])->assertRedirect(route('admin.forms.index'));

        $form->refresh();
        $this->assertSame('Updated Form Name', $form->title);
        $this->assertSame('hr', $form->category);
        $this->assertSame('existing-form.pdf', $form->file_path);
        $this->assertFileExists($oldFilePath);

        $this->put(route('admin.forms.update', $form), [
            'title' => 'Updated Form Name',
            'category' => 'hr',
            'file' => UploadedFile::fake()->create('updated-form.pdf', 10, 'application/pdf'),
        ])->assertRedirect(route('admin.forms.index'));

        $form->refresh();
        $newFilePath = $formsDirectory.'/'.$form->file_path;

        $this->assertSame('Updated Form Name', $form->title);
        $this->assertSame('hr', $form->category);
        $this->assertNotSame('existing-form.pdf', $form->file_path);
        $this->assertFileExists($newFilePath);
        $this->assertFileDoesNotExist($oldFilePath);
    } finally {
        File::delete($oldFilePath);
        if (isset($form)) {
            File::delete(public_path('forms/'.$form->file_path));
        }
    }
});

it('shows static guidance terminal support cards on the welcome page', function () {
    $this->get(route('welcome.page'))
        ->assertOk()
        ->assertSee('Guidance Terminal')
        ->assertSee('ICBA System Issues')
        ->assertSee('For ICBA system issues, call 1232, 127, or 1233.')
        ->assertSee('User Lock')
        ->assertSee('For a user lock, call 1223 or 1233.')
        ->assertSee('Domain Lock')
        ->assertSee('For a domain lock, call 1223 or 1233.')
        ->assertSee('Additional Guidance');
});
