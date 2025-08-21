@extends('front.app_front')


@section('content')

@include('front.app_listing')



@if($page_home_items->video_status == 'Show')
<div class="home-video" style="background-image: url({{ asset('uploads/site_photos/'.$page_home_items->video_background) }})">
    <div class="bg"></div>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h2>{{ $page_home_items->video_heading }}</h2>
                <p>
					{!! clean(nl2br($page_home_items->video_text)) !!}
                </p>
                <div class="video-section">
                    <a class="video-button" href="http://www.youtube.com/watch?v={{ $page_home_items->video_youtube_id }}"><i class="far fa-play-circle"></i></a>
                </div>
            </div>
        </div>
    </div>
</div>
@endif



@endsection



