<div class="card-carousel">
  @foreach ([1,2,3,4,5,6,7,8,9,10] as $item)
    <a href="/proyecto/1" class="d-block col-md-3 position-relative mb-3">
      <img src="{{ asset('img/0c6ae9cdd3424779e7910fa88f6ba08a3b4f7b9f.png') }}" alt="Proyectos Idea Iluminación" class="img-fluid w-100"
        style="height: 466px; object-fit:cover;">
      <div class="position-absolute text-white" style="bottom: 20px; left: 30px; font-weight: bold; font-size: 22px">
        /Casa FOA</div>
    </a>
  @endforeach
</div>