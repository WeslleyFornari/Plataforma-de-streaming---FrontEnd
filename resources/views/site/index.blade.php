@extends('layouts.app2')

@section('banner')

<section id="banner">
    <div class="item">
        <div class="content">
            <p> Lorem ipsum dolor sit amet consectetur adipisicing elit. Dignissimos laboriosam corporis tenetur? Expedita tempore natus neque at vel mollitia .</p>
            <div class="action">
                <a href="" class="btn btn-brand btn-lg">Clique Aqui</a>
            </div>
        </div>

        <img src="{{asset('assets/img/banner-01.png')}}" alt="">
    </div>

    <div class="item">
        <div class="content">
            <p> Lorem ipsum dolor sit amet consectetur adipisicing elit. Dignissimos laboriosam corporis tenetur? Expedita tempore natus neque at vel mollitia .</p>
            <div class="action">
                <a href="" class="btn btn-brand btn-lg">Clique Aqui</a>
            </div>
        </div>

        <img src="{{asset('assets/img/banner-01.png')}}" alt="">
    </div>

</section>
@endsection

@section('content')

<section id="carrossel-contents">
    <h2>Veja Mais</h2>

        <div class="lista-carrossel">
            @for($i = 1; $i<=10; $i++)
                @include('include._card')
            @endfor
        </div>
</section>


<section id="carrossel-contents">
    <h2>Veja Mais</h2>

        <div class="lista-carrossel">
            @for($i = 1; $i<=10; $i++)
                @include('include._card')
            @endfor
        </div>
</section>

@endsection


@section('scripts')
<script>

</script>
@endsection
