<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SliderStoreRequest;
use App\Http\Requests\Admin\SliderUpdateRequest;
use App\Services\NotificationService;
use App\Models\Slider;
use App\Traits\FileUpload;
use Illuminate\Http\Request;

use function PHPUnit\Framework\fileExists;

class SliderController extends Controller
{
    use FileUpload;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sliders = Slider::paginate(25);
        return view('admin.slider.index', compact('sliders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.slider.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SliderStoreRequest $request)
    {
        $slider = new Slider();
        
        $slider->image = $request->image ? $this->saveImage($request->file('image'), 'uploads') : null;
        $slider->title = $request->title;
        $slider->description = $request->description;
        $slider->serial = $request->serial;
        $slider->status = $request->status;
        $slider->save();

        NotificationService::CREATED();

        return to_route('admin.slider.index');
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Slider $slider)
    {
        return view('admin.slider.edit', compact('slider'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(SliderUpdateRequest $request, Slider $slider)
    {
        if ($request->hasFile('image')) {
        $slider->image = $this->saveImage($request->file('image'), 'uploads');
    }
        //remove the old image
        if($request->file('image') && $request->image && file_exists($request->file('image'))){
            unlink($request->file('image'));
        }

        $slider->title = $request->title;
        $slider->description = $request->description;
        $slider->serial = $request->serial;
        $slider->status = $request->status;
        $slider->save();

        NotificationService::UPDATED();

        return to_route('admin.slider.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Slider $slider)
    {
        try {
            $slider->delete();
            $this->deleteFile($slider->image);
            NotificationService::DELETED();
            return response()->json(['status' => 'success', 'message' => __('Delete successfully')], 200);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }
}
