@php
$g_settings = \App\Models\GeneralSetting::where('id',1)->first();
$dynamic_pages = \App\Models\DynamicPage::get();
$page_about_item = \App\Models\PageAboutItem::where('id',1)->first();
$page_faq_item = \App\Models\PageFaqItem::where('id',1)->first();
$page_blog_item = \App\Models\PageBlogItem::where('id',1)->first();
$page_listing_item = \App\Models\PageListingItem::where('id',1)->first();
$page_pricing_item = \App\Models\PagePricingItem::where('id',1)->first();
$page_contact_item = \App\Models\PageContactItem::where('id',1)->first();
$page_listing_location_item = \App\Models\PageListingLocationItem::where('id',1)->first();
$page_listing_age_item = \App\Models\PageListingAgeItem::where('id',1)->first();
@endphp

<!-- Start Navbar Area -->
<div class="navbar-area" id="stickymenu">

	<!-- Menu For Mobile Device -->
	<div class="mobile-nav">

	</div>

	<!-- Menu For Desktop Device -->
	<div class="main-nav">
		<div class="container">
			<nav class="navbar navbar-expand-md navbar-light">

				<div class="collapse navbar-collapse mean-menu" id="navbarSupportedContent">
					<ul class="navbar-nav {{ $g_settings->layout_direction == 'ltr' ? 'ml-auto' : 'mr-auto' }}">

						<li class="nav-item">
							<a href="{{ url('/') }}" class="nav-link">{{ MENU_HOME }}</a>
						</li>

                        @if($page_listing_item->status == 'Show')
						<li class="nav-item">
							<a href="{{ url('listing-result') }}" class="nav-link">{{ MENU_LISTING }}</a>
						</li>
                        @endif


						@if($page_faq_item->status == 'Show')
						<li class="nav-item">
							<a href="{{ route('front_faq') }}" class="nav-link">{{ MENU_FAQ }}</a>
						</li>
						@endif

                        @if($page_pricing_item->status == 'Show')
						<li class="nav-item">
							<a href="{{ route('front_pricing') }}" class="nav-link">{{ MENU_PRICING }}</a>
						</li>
                        @endif

                   

						@if($page_blog_item->status == 'Show')
						<li class="nav-item">
							<a href="{{ route('front_blogs') }}" class="nav-link">{{ MENU_BLOG }}</a>
						</li>
						@endif

                        @if($page_contact_item->status == 'Show')
						<li class="nav-item">
							<a href="{{ route('front_contact') }}" class="nav-link">{{ MENU_CONTACT }}</a>
						</li>
                        @endif

					</ul>
				</div>
			</nav>
		</div>
	</div>
</div>

   <!-- Send Message Modal -->
   <div class="modal fade modal_listing_detail" id="send_message_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">{{ SEND_MESSAGE }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('front_home_form') }}" method="post">
                    @csrf

                    <div class="form-group">
                        <label for="">{{ NAME }}</label>
                        <div>
                            <input type="text" name="visitor_name" class="form-control" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="">{{ PHONE }}</label>
                        <div>
                            <input type="text" name="visitor_phone" class="form-control" placeholder="+7(777) 777-7777">
                        </div>
                    </div>
                    @if($g_setting->google_recaptcha_status == 'Show')
                        <div class="form-group">
                            <div class="g-recaptcha" data-sitekey="{{ $g_setting->google_recaptcha_site_key }}"></div>
                        </div>
                    @endif
                    <div class="form-group">
                        <div>
                            <button type="submit" class="btn btn-success">{{ SEND_MESSAGE }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- // Send Message Modal -->
<!-- End Navbar Area -->
