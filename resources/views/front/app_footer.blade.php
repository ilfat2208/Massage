@php
$g_settings = \App\Models\GeneralSetting::where('id',1)->first();
$social_media = \App\Models\SocialMediaItem::orderBy('social_order', 'asc')->get();
$listing_ages = \App\Models\ListingAge::orderBy('listing_age_name','asc')->skip(0)->take(5)->get();
$listing_locations = \App\Models\ListingLocation::orderBy('listing_location_name','asc')->skip(0)->take(5)->get();
$page_faq_item = \App\Models\PageFaqItem::where('id',1)->first();
$page_blog_item = \App\Models\PageBlogItem::where('id',1)->first();
$page_privacy_item = \App\Models\PagePrivacyItem::where('id',1)->first();
$page_term_item = \App\Models\PageTermItem::where('id',1)->first();
$page_about_item = \App\Models\PageAboutItem::where('id',1)->first();
@endphp



<div class="footer-area">

	<div class="container">
		<div class="row">
            <div class="col-lg-12">
                <div class="footer-item">
                    <div class="info-for-users">
                        <div class="hr m10"></div>


                        <div class="box">
                            <h2>Лучшие проститутки  @if(isset($listing_location_detail->listing_location_name))
                                {{ $listing_location_detail->listing_location_name }}
                                @else
                                      @if(isset($listing_location_detail->listing_location_name))
                        {{ $listing_location_detail->listing_location_name }}
                        @else
                        Алматы
                        @endif
                                @endif для незабываемого эротического отдыха</h2>
                            <p>У вас есть развратные фантазии или особые пристрастия в сексе? А может быть просто хочется полноценно расслабиться и качественно отдохнуть в приятной компании? Проститутки       @if(isset($listing_location_detail->listing_location_name))
                        {{ $listing_location_detail->listing_location_name }}
                        @else
                        Алматы
                        @endif –профессиональные феи, которые исполнят любой каприз и удовлетворят по полной программе. Это роскошный эротический отдых без разочарований, табу и обязательств. Эти сексапильные проказницы – настоящий огонь в постели, вытворяют такое, что голова идет кругом!&nbsp;</p>
                            <h3>Бесподобный релакс для тела и души с жаркими путанами       @if(isset($listing_location_detail->listing_location_name))
                        {{ $listing_location_detail->listing_location_name }}
                        @else
                        Алматы
                        @endif</h3>
                            <p>Страстные, молодые и зрелые шлюхи       @if(isset($listing_location_detail->listing_location_name))
                        {{ $listing_location_detail->listing_location_name }}
                        @else
                        Алматы
                        @endif стараются во всем угодить мужчинам, готовы реализовать порочные желания и удовлетворять похоть до приятной усталости. Вам ни в чем не будет отказа, ведь они истинные профессионалки своего дела и никогда не разочаровывают клиентов своим сексуальным искусством.&nbsp;</p>
                            <p>Если хочется разнообразить свой интимный опыт новыми ощущениями, раскрепощенные во всех смыслах&nbsp;индивидуалки       @if(isset($listing_location_detail->listing_location_name))
                        {{ $listing_location_detail->listing_location_name }}
                        @else
                        Алматы
                        @endif&nbsp;– именно то, что вам нужно здесь и сейчас. Осталось только выбрать подходящую ночную бабочку и договориться с ней о жарком свидании. Развратные красотки обожают смелые эксперименты в постельке и готовы удовлетворить все ваши желания на 5+!</p>
                            <p>Опытные проститутки       @if(isset($listing_location_detail->listing_location_name))
                        {{ $listing_location_detail->listing_location_name }}
                        @else
                        Алматы
                        @endif предлагают разнообразное сексуальное меню, которое способно впечатлить даже самого требовательного гурмана:</p>
                            <ul type="disc">
                                <li>страстный классический секс в ваших любимых позах;</li>
                                <li>жаркий анал и групповой секс сразу с двумя девочками;</li>
                                <li>интимные услуги для семейных парочек;</li>
                                <li>легкое садо/мазо и сеансы в форматы жесткого БДСМ;</li>
                                <li>услуги Госпожи и Рабыни;</li>
                                <li>все виды эротического массажа;</li>
                                <li>игрушки, страпон, ролевые игры с разными сценариями и костюмами;</li>
                                <li>и еще масса пикантных сюрпризов для любителей погорячее.&nbsp;</li>
                            </ul>
                            <p>На нашем сайте путаны       @if(isset($listing_location_detail->listing_location_name))
                        {{ $listing_location_detail->listing_location_name }}
                        @else
                        Алматы
                        @endif размещают свои анкеты с откровенными фото, перечнем оказываемых услуг и условиями личной встречи, поэтому выбрать ту самую будет очень легко. На страницах нашего ресурса есть эксклюзивные предложения от любовниц транссексуалок, которые обязательно придутся по вкусу любителям экзотики. А также есть возможность отдохнуть сразу с двумя подружками и насладиться бесстыдным лесби-шоу. Все, что только пожелаете!</p>
                            <h3>Как заказать девочку по вызову?</h3>
                            <p>Чтобы развлечься с индивидуалкой       @if(isset($listing_location_detail->listing_location_name))
                        {{ $listing_location_detail->listing_location_name }}
                        @else
                        Алматы
                        @endif и провести с ней часик, два или незабываемую ночь, достаточно воспользоваться удобным фильтром на нашем сайте. Жаркие брюнеточки и похотливые блондинки, экзотические мулатки и рыжеволосые бестии, молодые и зрелые, стройные и аппетитные, дешевые и элитные – здесь вы обязательно найдете то, что нужно именно вам!</p>
                            <p>Сексапильные красотки горячо встретят у себя в апартаментах или быстренько приедут к вам домой, в офис, гостиницу, на дачу или в сауну. Они украсят собой мальчишник, избавят от одиночества в командировке, будут достойным эскортом на званом ужине или пафосном мероприятии. Многие девочки знают иностранные языки и могут составить компанию в путешествии или деловой поездке.</p>
                            <p>Наш сайт – это ваш шанс разнообразить свой интимный опыт новыми ощущениями и попробовать то, что всегда хотелось.</p>
                        </div>
                    </div>
                </div>
            </div>
			
			
		
		
		</div>
		<div class="row">
			<div class="col-md-12">
				<div class="copyright">
					<p>{{ $g_settings->footer_copyright }}</p>
				</div>
			</div>
		</div>
	</div>
</div>
