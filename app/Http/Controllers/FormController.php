<?php

namespace App\Http\Controllers;

use App\Models\DownloadableForm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class FormController extends Controller
{
    private const ALLOWED_EXTENSIONS = ['pdf', 'doc', 'docx', 'odt', 'xls', 'xlsx', 'ods','html'];

    public function index()
    {
        $forms = DownloadableForm::query()->latest()->paginate(8, ['*'], 'formsAdminPage');
        $categories = DownloadableForm::CATEGORIES;

        return view('forms.index', compact('forms', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', Rule::in(array_keys(DownloadableForm::CATEGORIES))],
            'file' => ['required', 'file', 'mimes:pdf,doc,docx,odt,xls,xlsx,ods,html', 'max:10240'],
        ]);

        $file = $request->file('file');
        $extension = strtolower($file->guessExtension() ?? '');

        if (! in_array($extension, self::ALLOWED_EXTENSIONS, true)) {
            return back()
                ->withErrors(['file' => 'The uploaded file type is not supported.'])
                ->withInput();
        }

        $filename = Str::uuid().'.'.$extension;
        $formsDirectory = public_path('forms');
        File::ensureDirectoryExists($formsDirectory);
        $file->move($formsDirectory, $filename);

        DownloadableForm::create([
            'title' => $validated['title'],
            'file_path' => $filename,
            'category' => $validated['category'],
        ]);

        return redirect()->route('admin.forms.index')->with('status', 'Form uploaded successfully.');
    }

    public function edit(DownloadableForm $downloadableForm)
    {
        $categories = DownloadableForm::CATEGORIES;

        return view('forms.edit', compact('downloadableForm', 'categories'));
    }

    public function update(Request $request, DownloadableForm $downloadableForm)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', Rule::in(array_keys(DownloadableForm::CATEGORIES))],
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx,odt,xls,xlsx,ods,html', 'max:10240'],
        ]);

        $previousFileName = $downloadableForm->file_path;
        $previousFilePath = public_path('forms/'.$previousFileName);
        $filePath = $previousFileName;

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $extension = strtolower($file->guessExtension() ?? '');

            if (! in_array($extension, self::ALLOWED_EXTENSIONS, true)) {
                return back()
                    ->withErrors(['file' => 'The uploaded file type is not supported.'])
                    ->withInput();
            }

            $filename = Str::uuid().'.'.$extension;
            $formsDirectory = public_path('forms');
            File::ensureDirectoryExists($formsDirectory);
            $file->move($formsDirectory, $filename);
            $filePath = $filename;
        }

        $downloadableForm->update([
            'title' => $validated['title'],
            'file_path' => $filePath,
            'category' => $validated['category'],
        ]);

        if ($filePath !== $previousFileName
            && File::exists($previousFilePath)
            && ! File::delete($previousFilePath)) {
            abort(500, 'The previous form file could not be deleted.');
        }

        return redirect()->route('admin.forms.index')->with('status', 'Form updated successfully.');
    }

    public function destroy(DownloadableForm $downloadableForm)
    {
        $filePath = public_path('forms/'.$downloadableForm->file_path);
        if (File::exists($filePath) && ! File::delete($filePath)) {
            abort(500, 'The form file could not be deleted.');
        }

        $downloadableForm->delete();

        return redirect()->route('admin.forms.index')->with('status', 'Form deleted successfully.');
    }
}
