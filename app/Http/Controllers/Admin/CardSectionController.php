<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CardSection;
use App\Services\NotificationService;
use App\Traits\FileUpload;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;

class CardSectionController extends Controller
{
     use FileUpload;

    /**
     * Display a listing of the resource.
     */
    public function index() : View
    {
        $cardSection = CardSection::first();
        return view('admin.card-section.index', compact('cardSection'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function updateCardOne(Request $request)
    {
        $validatedData = $request->validate([
            'background_image_one' => ['nullable', 'image', 'max:2000'],
            'card_title_one' => ['nullable', 'string', 'max:255'],
            'button_text_one' => ['nullable', 'string', 'max:255'],
            'button_url_one' => ['nullable', 'string', 'max:255'],
        ]);

        if($request->hasFile('background_image_one')) {
            $validatedData['background_image_one'] = $this->uploadFile($request->file('background_image_one'));
        }

        CardSection::updateOrCreate(
            ['id' => 1],
            $validatedData
        );

        NotificationService::UPDATED();

        return back();
    }

      /**
     * Update the specified resource in storage.
     */
    public function updateCardTwo(Request $request)
    {
        $validatedData = $request->validate([
            'background_image_two' => ['nullable', 'image', 'max:2000'],
            'card_title_two' => ['nullable', 'string', 'max:255'],
            'button_text_two' => ['nullable', 'string', 'max:255'],
            'button_url_two' => ['nullable', 'string', 'max:255'],
        ]);

        if($request->hasFile('background_image_two')) {
            $validatedData['background_image_two'] = $this->uploadFile($request->file('background_image_two'));
        }

        CardSection::updateOrCreate(
            ['id' => 1],
            $validatedData
        );

        NotificationService::UPDATED();

        return back();
    }
}
