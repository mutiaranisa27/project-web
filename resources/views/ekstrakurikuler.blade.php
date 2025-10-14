<x-navbar />

<div class="container my-5">
  <div class="row gap-3 justify-content-center">
    @foreach ($data as $item)
      <div class="col-3 my-3   ">
        <div class="card shadow" style="width: 18rem;">
          <img src="{{ $item->image }}" width="286" height="250" class="card-img-top" alt="{{ $item->nama_ekstra }}" />
          <div class="card-body">
            <h5 class="card-title">{{ $item->nama_ekstra }}</h5>
          </div>
        </div>
      </div>
    @endforeach
  </div>
</div>

<x-footer />