@extends('layouts.app')

@section('content')
    @include('components.jumbo', ['title' => 'students achievements'])
    <section id="s-ach" class="my-5 s-ach">
        <div class="container">
            <div class="section-title">
                <h1>description</h1>
            </div>
            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Pariatur nostrum et rerum harum itaque nam maiores.
                At consequatur esse labore inventore obcaecati consequuntur in quibusdam distinctio ipsam. Rem, deleniti
                soluta.</p>
            <hr>
            <!-- Student's achievements -->

            @if ($achievements->count() > 0)
                @foreach ($achievements as $id => $item)
                    <div class="row">
                        <!-- Student's name -->
                        <div class="section-title d-lg-none">
                            <h4>{{ $id + 1 }}. {{ $item->name }}</h4>
                        </div>
                        <div class="col-lg-6 order-2 order-lg-1 mb-3">
                            <!-- Student's name -->
                            <div class="section-title d-none d-lg-block">
                                <h4>{{ $id + 1 }}. {{ $item->name }}</h4>
                            </div>
                            <p>{{ $item->description }}</p>
                        </div>
                        <div class="col-lg-6 order-1 order-lg-2 mb-3">
                            <img src="/storage/{{ $item->photo }}" alt="{{ $item->name }}" class="img-fluid w-100 h-100">
                        </div>
                    </div>
                    <hr>
                @endforeach
            @else
                <div class="alert alert-info text-center">
                    There are no achievements present at the moment; please check again later.
                </div>
            @endif

            <!-- Pagination -->
            {{ $achievements->links() }}
            <!-- End of pagination -->
        </div>
    </section>
@endsection
