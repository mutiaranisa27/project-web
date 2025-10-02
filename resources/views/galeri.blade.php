<x-navbar />

<div class="container my-5">
  <div class="row mb-4">
    <div class="col-md-12">
      <h1>Galeri</h1>
    </div>
  </div>

  <div class="row">
    @foreach ($data as $item)
      <div class="col-md-3 my-3">
        <div class="card" style="width: 100%;">
          <img src="{{ $item->img }}" width="100%" height="200" class="card-img-top" alt="Galeri Image">
        </div>
      </div>
    @endforeach
  </div>
</div>

<x-footer />
