<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.5.8/slick-theme.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.5.8/slick.css">
    <link rel="stylesheet" type="text/css" href="assets/style/bootstrap.min.css">
    <title>Blog Detail</title>

    <style type="text/css">
        /*		Recent Post css Start*/

        .the-occams-way {
            padding-bottom: 50px;
            padding-top: 16px;
        }

        .the-occams-way h1 {
            line-height: 0.9 !important;
        }

        .the-occams-way p {
            padding: 0px 220px 0px 200px;
            color: #afafaf;
            text-align: center;
        }

        .home-globally h2 {
            font-family: "Lato", arial, sans-serif;
            font-weight: 700 !important;
            font-size: 42px !important;

        }

        .home-globally h1 {
            font-family: "Lato", arial, sans-serif;
            font-weight: 700 !important;
            font-size: 42px !important;

        }

        .as-seen-title span {
            background: linear-gradient(90deg, #F36B21 0%, #1758A8 100%);
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-size: 36px;
            font-weight: 700;
        }

        .blog-filt-btn {
            text-align: center;
            color: #828383;
            font-size: 14px;
            padding: 10px 20px 10px 20px;
            border-radius: 25px;
            border: 1px solid #828383;
            cursor: pointer;
            margin-left: 6px;
            background-color: #ffff;
        }

        .blog-filt-btn:hover {
            color: #000000;
        }

        .srch-fltr {
            border: none;
            background-color: unset;
            padding-left: 140px;
        }

        .recnt-pst-txt {
            font-size: 30px;
            color: #000000;
        }

        .et_pb_divider_internal_deepblog {
            margin-left: -28px;
        }

        .et_pb_divider_internal_deepblog:before {
            border-top-color: #2a2a2a;
            border-top-width: 2px;
        }

        .et_pb_divider_internal_deepblog:before {
            content: "";
            width: 18%;
            height: 12px;
            display: block;
            border-top-color: #000 !important;
            border-top: 3px solid rgb(0 0 0);
            position: relative;
            left: 29px;
        }



        /*		Recent Post css End*/

        .card-block {
            padding: 20px;
        }

        .blog-card {
            border-radius: 16px 16px 16px 16px;
            overflow: hidden;
        }

        .blog-card img {
            margin-bottom: 15px;
            border-radius: 20px;
        }

        .card-img-top {
            width: 100%;
        }

        .deepin_body {
            padding: 30px 30px;
            border: 1px solid #D5D5D5;
            border-radius: 20px;
        }

        .card-title {
            font-weight: 600;
            font-size: 16px;
            color: #000000 !important;
            line-height: 1.4em;
        }

        .blog-date {
            margin: unset;
        }

        .divider-recnt-pst {
            width: 91%;
            height: 12px;
            border-top: 1px solid #B8B8B8;

        }

        .card-text {
            font-size: 16px;
            padding-top: 14px;
        }

        .text-left_tax {
            padding: 100px;
        }

        .deep_btn_1 {
            padding-top: 23px;
        }

        .blog-orange_button {
            padding: 10px 10px 10px 20px;
            position: relative;
            background-color: #ff6a00;
            border-radius: 50px;
            cursor: pointer;
            outline: none;
            overflow: hidden;
            transition: 500ms;
            color: #FFFFFF !important;
            border-width: 2px !important;
            border-radius: 53px;
            font-size: 15px;
            font-weight: 100 !important;
        }

        .blog-orange_button .blog-btn-text-orange .fas {
            opacity: 0;
            transform: translateX(50%) !important;
            font-size: 13px;
        }

        .blog-btn-text-orange:hover .fas {
            opacity: 1;
            transition: all 0.3s ease-in-out;
            transform: translateX(70%) !important;
        }

        .blog-btn-text-orange:hover {
            transform: translateX(-7px);
            transition: all 0.3s ease-in-out;
            display: inline-block;
        }

        .year-btn {
            font-size: 12px;
            color: #828383;
            padding: 10px 20px;
            background-color: #ffffff;
            border-radius: 50px;
            border: 1px solid #828383;
        }

        .year-btn:hover {
            font-size: 12px;
            color: #ffffff;
            padding: 10px 20px;
            background-color: #F36B21;
            border-radius: 50px;
            border: none;
        }

        .month-list {
            padding: 40px 5px 0px 5px;

        }

        .month-list a {
            margin-top: 0px;
            margin-bottom: 0px;
            font-weight: 600;
            color: #000;
        }

        .month-list-left {
            width: 36%;
            border-right: 1px solid;
            line-height: 2;
        }

        .month-list-right {
            width: 40%;
            padding-left: 50px;
            line-height: 2;
        }

        .first-container {
            margin-top: 150px;
        }
        .year_active{
            font-size: 12px;
            color: #ffffff;
            padding: 10px 20px;
            background-color: #F36B21;
            border-radius: 50px;
            border: none;
        }
        .month_active{
            color: #F36B21 !important;
            text-decoration: none;
        }

        /* Loader */
        #loader {
            display: none;
            text-align: center;
            padding: 10px;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div class="container first-container">
        <div class="row">
            <div class="col-md-3">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12 the-occams-way text-left home-globally as-seen-title">
                            <h1 data-aos="fade-up" data-aos-duration="1000">
                                <span class="">Recent Posts</span>
                            </h1>
                        </div>

                        <div class="container">
                            <div class="row">
                                <div class="input-group rounded the-occams-way">
                                    <input type="search" class="form-control rounded" placeholder="Search"
                                        aria-label="Search" aria-describedby="search-addon" />
                                    <span class="input-group-text border-0" id="search-addon">
                                        <i class="fas fa-search"></i>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="container">
                            <div class="row">
                                @if($latestBlogs && $latestBlogs->count() > 0)
                                    @foreach ($latestBlogs as $latestBlog)
                                        <div class="recnt-pst-txt">
                                            <p><a href="{{route('blogs.show',$latestBlog->slug)}}">{{ $latestBlog->name }}</a></p>
                                            <div class="divider-recnt-pst"></div>
                                        </div>
                                    @endforeach
                                @endif
                                <div class="recnt-pst-txt">
                                    <p>The Future of R&D Tax Credits: Adapting to Emerging Technologies</p>
                                    <div class="divider-recnt-pst"></div>
                                </div>
                                <div class="recnt-pst-txt">
                                    <p>Occams Advisory’s Vision for Bitcoin Investment</p>
                                    <div class="divider-recnt-pst"></div>
                                </div>
                                <div class="recnt-pst-txt">
                                    <p>Occams Advisory is the most futuristic company in 2024</p>
                                    <div class="divider-recnt-pst"></div>
                                </div>
                                <div class="recnt-pst-txt">
                                    <p>Anupam Satyasheel is one of the most admired leaders of 2024</p>
                                    <div class="divider-recnt-pst"></div>
                                </div>
                                <div class="recnt-pst-txt">
                                    <p>Breathing Life Back into Business: A Staffing Company’s Success Story</p>
                                </div>
                            </div>
                        </div>

                        <div class="spacing"></div>

                        <div class="col-md-12 the-occams-way text-left home-globally as-seen-title">
                            <h1 data-aos="fade-up" data-aos-duration="1000">
                                <span class="">Archives</span>
                            </h1>
                        </div>

                        <div id="years_dom">
                            @if($years && count($years) > 0)
                                @foreach ($years as $year)
                                    @if($year != '')
                                        <button onclick="fetchBlogPosts({{$year}})" id="year_{{$year}}" class="year-btn {{($_GET['year'] == $year ? 'year_active' : '')}}">{{ $year }}</button>
                                    @endif
                                @endforeach
                            @endif
                        </div>

                        <div class="container">
                            <div class="row month-list">
                                <div class="col-md-6 text-left month-list-left">
                                    <a href="javascript:void()" onclick="fetchMonthwise('1');">January</a><br>
                                    <a href="javascript:void()" onclick="fetchMonthwise('2');">February</a><br>
                                    <a href="javascript:void()" onclick="fetchMonthwise('3');">March</a><br>
                                    <a href="javascript:void()" onclick="fetchMonthwise('4');">April</a><br>
                                    <a href="javascript:void()" onclick="fetchMonthwise('5');">May</a><br>
                                    <a href="javascript:void()" onclick="fetchMonthwise('6');">June</a><br>
                                </div>
                                <div class="col-md-6 text-left month-list-right">
                                    <a href="javascript:void()" onclick="fetchMonthwise('7');">July</a><br>
                                    <a href="javascript:void()" onclick="fetchMonthwise('8');">August</a><br>
                                    <a href="javascript:void()" onclick="fetchMonthwise('9');">September</a><br>
                                    <a href="javascript:void()" onclick="fetchMonthwise('10');">October</a><br>
                                    <a href="javascript:void()" onclick="fetchMonthwise('11');">November</a><br>
                                    <a href="javascript:void()" onclick="fetchMonthwise('12');">December</a><br>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-9">
                <!-- Loader -->
                <div id="loader">Loading posts...</div>

                <div id="blogPosts">
                    @include('web.blog.post-list', ['posts' => $posts])
                </div>
            </div>
        </div>
    </div>


</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
    crossorigin="anonymous"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
    integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>
    function fetchBlogPosts(year) {
        // let category = $('#categoryFilter').val();

        $('#loader').show(); // Show loader

        $.ajax({
            url: "/fetch-blogposts-year",
            method: "GET",
            data: { year: year},
            success: function (response) {
                $('#blogPosts').html(response.posts); // Update posts
                $('#loader').hide(); // Hide loader
                $('#years_dom').find('.year-btn').removeClass("year_active");
                $('#years_dom').find('#year_'+year).addClass("year_active");
            },
            error: function () {
                alert("Failed to load posts!");
                $('#loader').hide();
            }
        });
    }

    function fetchMonthwise(month){
        $('#loader').show(); // Show loader
        let year = $('#years_dom').find('.year_active').text();

        $.ajax({
            url: "/fetch-blogposts-year",
            method: "GET",
            data: { year: year, month: month},
            success: function (response) {
                $('#blogPosts').html(response.posts); // Update posts
                $('#loader').hide(); // Hide loader
                var i = 0;
                $('.month-list a').each(function(){
                    i++;
                    if(i == month)
                    {
                        $(this).attr("class","month_active");
                    }else{
                        $(this).attr("class","");
                    }
                })
            },
            error: function () {
                alert("Failed to load posts!");
                $('#loader').hide();
            }
        });
    }
</script>
</html>