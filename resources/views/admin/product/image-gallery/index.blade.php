
      <!-- Main Content -->
        {{-- <section class="section">
          <div class="section-header">
            <h1>Product Image Gallery</h1>
          </div>
         <div class="mb-3">
            <a href="{{route('admin.products.index')}}" class="btn btn-primary">Back</a>
         </div>
          <div class="section-body">
            <div class="row">
                <div class="col-12">
                  <div class="card">
                    <div class="card-header">
                      <h4>Product: {{$product->name}}</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{route('admin.products-image-gallery.store',[$product->id])}}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group">
                                <label for="">Image <code>(Multiple image supported!)</code></label>
                                <input type="file" name="image[]" class="form-control" multiple>
                                <input type="hidden" name="product" value="{{$product->id}}">
                            </div>
                            <button type="submit" class="btn btn-primary">Upload</button>
                        </form>
                    </div>

                  </div>
                </div>
              </div>

            <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h4>All Images</h4>
                  </div>
                   <div class="card-body">
                        <div class="card">
                            <div class="table-responsive">
                                <table class="table table-vcenter card-table table-striped">
                                    <thead>
                                        <tr>
                                            <th>{{ __('Image') }}</th>
                                            <th>{{ __('Date') }}</th>
                                            <th class="w-8"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($products as $product)
                                        <tr>
                                            <td>
                                            @if($product->image)
                                                <img src="{{ asset($product->image) }}" alt="" style="max-width: 100px; height: auto;">
                                            @else
                                                <span>No Image</span>
                                            @endif
                                        </td>

                                            <td>{{ $product->created_at->format('d/m/Y') }}</td>
                                            <td >
                                                
                                                <a class="delete-item text-danger"
                                                    href="{{ route('admin.products-image-gallery.destroy', ['image_gallery'=>$product->id,'product'=>$product->id]) }}"><i
                                                        class="ti ti-trash"></i></a>

                                            </td>
                                        </tr>
                                        @empty
                                            <td colspan="6" class="text-center text-secondary">{{ __('No products Image found') }}</td>
                                        @endforelse

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer text-end">
                        {{ $products->links() }}
                    </div>

                </div>
              </div>
            </div>

          </div>
        </section> --}}

        @extends('admin.layouts.master')

@section('content')
    <div class="page-wrapper">
        <div class="page-body">
            <div class="container-xl">
                <div class="card">
                    <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ __('All Product Image') }}</h3>
                </div>
                <div class="card-actions">
                    <x-admin.back-button :href="route('admin.products.index')" style="margin-right: 50px" />
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <h4>Product: {{ $product->name }}</h4>
                    </div>
                    
                    <div class="card">
                        <div class="card-body">
                            <form action="{{ route('admin.products-image-gallery.store', $product->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="form-group mb-3">
                                    <label class="form-label">Image <code>(Multiple image supported!)</code></label>
                                    <input type="file" name="image[]" class="form-control" multiple>
                                    <input type="hidden" name="product" value="{{ $product->id }}">
                                </div>
                                <button type="submit" class="btn btn-primary">Upload</button>
                            </form>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="card">
                            <div class="table-responsive">
                                <table class="table table-vcenter card-table table-striped">
                                    <thead>
                                        <tr>
                                            <th>{{ __('Image') }}</th>
                                            <th>{{ __('Date') }}</th>
                                            <th class="w-8"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($images as $image)
                                        <tr>
                                            <td>
                                            @if($image->image)
                                                <img src="{{ asset($image->image) }}" alt="" style="max-width: 100px; height: auto;">
                                            @else
                                                <span>No Image</span>
                                            @endif
                                        </td>

                                            <td>{{ $image->created_at->format('d/m/Y') }}</td>
                                            <td >
                                                
                                                <a class="delete-item text-danger"
                                                    href="{{ route('admin.products-image-gallery.destroy',  ['product' => $product->id, 'image_gallery' => $image->id]) }}"><i
                                                        class="ti ti-trash"></i></a>

                                            </td>
                                        </tr>
                                        @empty
                                            <td colspan="6" class="text-center text-secondary">{{ __('No products Image found') }}</td>
                                        @endforelse

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer text-end">
                        {{ $images->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection



