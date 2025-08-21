<div class="search-section" >

    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1>{{ $page_home_items->search_heading }}</h1>
                <p>
                    {{ $page_home_items->search_text }}
                </p>
                <div class="box">
                    <form action="{{ url('search-listing') }}" method="POST">
                        @csrf
                        <div class="input-group input-box mb-3">
                            <input type="text" class="form-control" placeholder="{{ FIND_ANYTHING }}" name="text">
                            <select name="location[]" class="form-control select2">
                                <option value="">{{ SELECT_LOCATION }}</option>
                                @foreach($listing_locations as $row)
                                    <option value="{{ $row->id }}">{{ $row->listing_location_name }}</option>
                                @endforeach
                            </select>
                            <select name="brand[]" class="form-control select2">
                                <option value="">{{ SELECT_AGE }}</option>
                                @foreach($listing_ages as $row)
                                    <option value="{{ $row->id }}">{{ $row->listing_age_name }}</option>
                                @endforeach
                            </select>
                            <select name="listing_type" class="form-control select2">
                                <option value="">{{ SELECT_TYPE }}</option>
                                <option value="Girl">{{ GIRL }}</option>
                                <option value="Massage">{{ MASSAGE }}</option>
                            </select>
                            <div class="input-group-append">
                                <button type="submit"><i class="fa fa-search"></i> {{ SEARCH }}</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
