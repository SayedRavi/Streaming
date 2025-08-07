@extends('layouts.app')

@section('content')
{{--<div class="container">--}}
{{--    <div class="row justify-content-center">--}}
{{--        <div class="col-md-8">--}}
{{--            <div class="card">--}}
{{--                <div class="card-header">{{ __('Dashboard') }}</div>--}}

{{--                <div class="card-body">--}}
{{--                    @if (session('status'))--}}
{{--                        <div class="alert alert-success" role="alert">--}}
{{--                            {{ session('status') }}--}}
{{--                        </div>--}}
{{--                    @endif--}}

{{--                    {{ __('You are logged in!') }}--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}
{{--</div>--}}

<!-- Hero Section Begin -->
<section class="hero" style=" background-color: #0b0c2a">
    <div class="container">
        <div class="hero__slider owl-carousel">
            @foreach($shows as $show)
                <div class="hero__items set-bg" data-setbg="{{asset('assets/img/'.$show->image)}}">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="hero__text">
                                <div class="label">{{$show->genre}}</div>
                                <h2>{{$show->name}}</h2>
                                <p>{{$show->description}}</p>
                                <a href="{{route('anime.watching', ['show_id' => $show->id, 'episode_id' =>  1])}}"><span>Watch Now</span> <i class="fa fa-angle-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach


        </div>
    </div>
</section>
<!-- Hero Section End -->
<!-- Product Section Begin -->
<section class="product spad" style="background-color: #0b0c2a;">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="trending__product">
                    <div class="row">
                        <div class="col-lg-8 col-md-8 col-sm-8">
                            <div class="section-title">
                                <h4>Trending Now</h4>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-4">
                            <div class="btn__all">
                                <a href="#" class="primary-btn">View All <span class="arrow_right"></span></a>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        @foreach($trending_shows as $tShow)
                            <div class="col-lg-4 col-md-6 col-sm-6">
                                <div class="product__item">
                                    <div class="product__item__pic set-bg" data-setbg="{{asset('assets/img/'.$tShow->image.'')}}">
{{--                                        <div class="ep">18 / 18</div>--}}
{{--                                        <div class="comment"><i class="fa fa-comments"></i> 11</div>--}}
{{--                                        <div class="view"><i class="fa fa-eye"></i> 9141</div>--}}
                                    </div>
                                    <div class="product__item__text">
                                        <ul>
                                            <li>Active</li>
                                            <li>TV Show</li>
                                        </ul>
                                        <h5><a href="{{route('anime.show-details', $tShow->id)}}">{{$tShow->name}}</a></h5>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                    </div>
                </div>
                <div class="popular__product">
                    <div class="row">
                        <div class="col-lg-8 col-md-8 col-sm-8">
                            <div class="section-title">
                                <h4>Adventure Shows</h4>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-4">
                            <div class="btn__all">
                                <a href="#" class="primary-btn">View All <span class="arrow_right"></span></a>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        @foreach($adventure_shows as $ad_show)
                            <div class="col-lg-4 col-md-6 col-sm-6">
                                <div class="product__item">
                                    <div class="product__item__pic set-bg" data-setbg="{{asset('assets/img/'.$ad_show->image)}}">
{{--                                        <div class="ep">18 / 18</div>--}}
{{--                                        <div class="comment"><i class="fa fa-comments"></i> 11</div>--}}
{{--                                        <div class="view"><i class="fa fa-eye"></i> 9141</div>--}}
                                    </div>
                                    <div class="product__item__text">
                                        <ul>
                                            <li>Active</li>
                                            <li>TV Show</li>
                                        </ul>
                                        <h5><a href="{{route('anime.show-details', $ad_show->id)}}">{{$ad_show->name}}</a></h5>
                                    </div>
                                </div>
                            </div>

                        @endforeach
                    </div>
                </div>
                <div class="recent__product">
                    <div class="row">
                        <div class="col-lg-8 col-md-8 col-sm-8">
                            <div class="section-title">
                                <h4>Recently Added Shows</h4>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-4">
                            <div class="btn__all">
                                <a href="#" class="primary-btn">View All <span class="arrow_right"></span></a>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                       @foreach($recent_shows as $recent_show)
                            <div class="col-lg-4 col-md-6 col-sm-6">
                                <div class="product__item">
                                    <div class="product__item__pic set-bg" data-setbg="{{asset('assets/img/'.$recent_show->image)}}">
{{--                                        <div class="ep">18 / 18</div>--}}
{{--                                        <div class="comment"><i class="fa fa-comments"></i> 11</div>--}}
{{--                                        <div class="view"><i class="fa fa-eye"></i> 9141</div>--}}
                                    </div>
                                    <div class="product__item__text">
                                        <ul>
                                            <li>Active</li>
                                            <li>TV Show</li>
                                        </ul>
                                        <h5><a href="{{route('anime.show-details', $recent_show->id)}}">{{$recent_show->name}}</a></h5>
                                    </div>
                                </div>
                            </div>

                       @endforeach
                    </div>
                </div>
                <div class="live__product">
                    <div class="row">
                        <div class="col-lg-8 col-md-8 col-sm-8">
                            <div class="section-title">
                                <h4>Live Action</h4>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-4">
                            <div class="btn__all">
                                <a href="#" class="primary-btn">View All <span class="arrow_right"></span></a>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        @foreach($live_shows as $live_show)
                            <div class="col-lg-4 col-md-6 col-sm-6">
                                <div class="product__item">
                                    <div class="product__item__pic set-bg" data-setbg="{{asset('assets/img/'.$live_show->image)}}">
{{--                                        <div class="ep">18 / 18</div>--}}
{{--                                        <div class="comment"><i class="fa fa-comments"></i> 11</div>--}}
{{--                                        <div class="view"><i class="fa fa-eye"></i> 9141</div>--}}
                                    </div>
                                    <div class="product__item__text">
                                        <ul>
                                            <li>Active</li>
                                            <li>Movie</li>
                                        </ul>
                                        <h5><a href="{{route('anime.show-details', $live_show->id)}}">{{$live_show->name}}</a></h5>
                                    </div>
                                </div>
                            </div>

                        @endforeach
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-8">
                <div class="product__sidebar">
                    <div class="product__sidebar__view">
                    </div>
                </div>
                <div class="product__sidebar__comment">
                    <div class="section-title">
                        <h5>For You</h5>
                    </div>
                    @foreach($foryous as $foryou)
                        <div class="product__sidebar__comment__item">
                            <div class="product__sidebar__comment__item__pic">
                                <img width="60px" height="60px" src="{{asset('assets/img/'.$foryou->image)}}" alt="">
                            </div>
                            <div class="product__sidebar__comment__item__text">
                                <ul>
                                    <li>Active</li>
                                    <li>Movie</li>
                                </ul>
                                <h5><a href="{{route('anime.show-details', $foryou->id)}}">{{$foryou->name}}</a></h5>
{{--                                <span><i class="fa fa-eye"></i> 19.141 Viewes</span>--}}
                            </div>
                        </div>

                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Product Section End -->
@endsection
