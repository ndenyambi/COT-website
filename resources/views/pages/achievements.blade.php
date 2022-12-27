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
            <div class="row">
                <!-- Student's name -->
                <div class="section-title d-lg-none">
                    <h4>1. gwei michael wawa</h4>
                </div>
                <div class="col-lg-6 order-2 order-lg-1 mb-3">
                    <!-- Student's name -->
                    <div class="section-title d-none d-lg-block">
                        <h4>1. gwei michael wawa</h4>
                    </div>
                    <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Perferendis, excepturi. Amet esse, dolor
                        obcaecati dolores distinctio, eum repudiandae nemo nobis, possimus excepturi animi. Tempore dolor
                        assumenda iusto veniam excepturi obcaecati.</p>
                    <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Perferendis, excepturi. Amet esse, dolor
                        obcaecati dolores distinctio, eum repudiandae nemo nobis, possimus excepturi animi. Tempore dolor
                        assumenda iusto veniam excepturi obcaecati.</p>
                    <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Perferendis, excepturi. Amet esse, dolor
                        obcaecati dolores distinctio, eum repudiandae nemo nobis, possimus excepturi animi. Tempore dolor
                        assumenda iusto veniam excepturi obcaecati.</p>
                </div>
                <div class="col-lg-6 order-1 order-lg-2 mb-3">
                    <img src="/storage/img/michael.jpeg" alt="" class="img-fluid w-100">
                </div>
            </div>
            <hr>
            <!-- Student's achievements -->
            <div class="row">
                <!-- Student's name -->
                <div class="section-title d-lg-none">
                    <h4>2. gwei michael wawa</h4>
                </div>
                <div class="col-lg-6 order-2 order-lg-1 mb-3">
                    <!-- Student's name -->
                    <div class="section-title d-none d-lg-block">
                        <h4>2. gwei michael wawa</h4>
                    </div>
                    <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Perferendis, excepturi. Amet esse, dolor
                        obcaecati dolores distinctio, eum repudiandae nemo nobis, possimus excepturi animi. Tempore dolor
                        assumenda iusto veniam excepturi obcaecati.</p>
                    <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Perferendis, excepturi. Amet esse, dolor
                        obcaecati dolores distinctio, eum repudiandae nemo nobis, possimus excepturi animi. Tempore dolor
                        assumenda iusto veniam excepturi obcaecati.</p>
                    <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Perferendis, excepturi. Amet esse, dolor
                        obcaecati dolores distinctio, eum repudiandae nemo nobis, possimus excepturi animi. Tempore dolor
                        assumenda iusto veniam excepturi obcaecati.</p>
                </div>
                <div class="col-lg-6 order-1 order-lg-2 mb-3">
                    <img src="/storage/img/michael.jpeg" alt="" class="img-fluid w-100">
                </div>
            </div>
            <hr>
            <!-- Pagination -->
            <nav aria-label="Staffs pagination">
                <ul class="pagination justify-content-center">
                    <li class="page-item">
                        <a class="page-link" href="#" aria-label="Previous">
                            <span aria-hidden="true">&laquo;</span>
                        </a>
                    </li>
                    <li class="page-item"><a class="page-link" href="#">1</a></li>
                    <li class="page-item active"><a class="page-link" href="#">2</a></li>
                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                    <li class="page-item">
                        <a class="page-link" href="#" aria-label="Next">
                            <span aria-hidden="true">&raquo;</span>
                        </a>
                    </li>
                </ul>
            </nav>
            <!-- End of pagination -->
        </div>
    </section>
@endsection
