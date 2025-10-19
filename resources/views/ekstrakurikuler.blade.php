<x-navbar />
<style>
  .card{
    transition: 0.3s ease-in-out;
    cursor: pointer;
  }
  .card:hover {
    transform: scale(1.05);
    box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.2)
  }
</style>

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