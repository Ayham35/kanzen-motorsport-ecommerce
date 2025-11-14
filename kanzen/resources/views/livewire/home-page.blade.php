<div>

  

  <section class="maincontainer">

  <div class="slider-wrapper">
  
    <h1>
      Kanzen Motorsports
    </h1>
  
      <div class="slider">
        <img id="slide-1" src="{{ asset('images/main2.jpg') }}" alt="Main Image">
        <img id="slide-2" src="{{ asset('images/main3.jpg') }}" alt="Main Image">
        <img id="slide-3" src="{{ asset('images/main6.jpg') }}" alt="Main Image">      
      </div>      
      <div class="slider-nav">
        <a href="#slide-1"></a>
        <a href="#slide-2"></a>
        <a href="#slide-3"></a>
      </div>
    </div>
  </section>
  
    <br>
    <br>
  
    <section class="desc">
      <h1>
        Welcome to Kanzen Motorsports 完全
      </h1>
      <h3>完全: completeness; perfection</h3>
      <br>
      <h2>Your one stop shop for all your perfomance and aerodynamic requirements to take your car to the track. We take the headache out of sourcing the next upgrades for your project. Sticking the latest high quality parts for almost every vehicle enthusiast.</h2>
      <br>
      <h2>Not only can you find parts quicker, but they can also be shipped straight to our workshop. All you need to do is bring your car, and we'll do the rest</h2>
    </section>
  
    {{-- {{ asset('images/magnaflow.jpg') }} --}}

    <hr class="sectiondivide">


    <h1 class="head">
      Featured Items
    </h1>
  


    <section class="product_card">

      <div class="card" style="width: 25%;">
        <img src="{{ asset('images/bilstein.webp') }}" class="card-img-top" alt="...">
        <div class="card-body">
          <h5 class="card-title">Bilstein Suspenions</h5>
        </div>
      </div>
      <div class="card" style="width: 25%;">
        <img src="{{ asset('images/hnr__55014.jpg') }}" class="card-img-top" alt="...">
        <div class="card-body">
          <h5 class="card-title">H&R Performance</h5>
        </div>
      </div>
      <div class="card" style="width: 25%;">
        <img src="{{ asset('images/liberty.jpg') }}" class="card-img-top" alt="...">
        <div class="card-body">
          <h5 class="card-title">Liberty Walk BodyKits</h5>
        </div>
      </div>
      <div class="card" style="width: 25%;">
        <img src="{{ asset('images/mishimoto_1.jpg') }}" class="card-img-top" alt="...">
        <div class="card-body">
          <h5 class="card-title">Mishimoto Intercoolers</h5>  
        </div>

        <br>
        <br>
    </section>

    <section class="productbutton">
      <div class="overlay">
          <h1>To browse through our collection of performance and aerodynamic parts to find the right fit for your vehicle, click the button below</h1>
          <button class="bg-white hover:bg-gray-100 text-gray-800 font-semibold py-2 px-4 border border-gray-400 rounded shadow" href="{{ route('products') }}">
              View Products
          </button>
      </div>
  </section>



  

</div>