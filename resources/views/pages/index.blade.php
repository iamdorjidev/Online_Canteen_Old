@extends('layouts.app')
@section('content')
    
        <!-- Header -->
        <section id="header-slider" class="owl-carousel">
            <div align ="center" class="item">
                <div class="container">
                    <div class="header-content">
                    <div style="background: rgba(32, 32, 32, 0.73);border-top: 8px solid #db3056;border-bottom: 4px solid #db3056;padding-top:20px; opacity: 1;">
                    <a type="button"  class="btn" href="/order" >Order Now</a>
                    <b> <p class="header-sub-title">"You can Order your food online"</p></b>
                    </div>
                    </div> <!-- /.header-content -->
                </div>
            </div>
            <div align ="center"class="item">
                <div class="container">
                    <div class="header-content">
                    <div style="background: rgba(32, 32, 32, 0.73);border-top: 8px solid #db3056;border-bottom: 4px solid #db3056; padding-top:20px; opacity: 1;">
                    <a type="button"  class="btn " href="/order" >Order Now</a>
                    <b> <p class="header-sub-title">"Select the best food of your taste"</p></b>
                    </div>
                    </div> <!-- /.header-content -->
                </div>
            </div>
            <div align ="center"class="item">
                <div class="container">
                    <div class="header-content">
                    <div style="background: rgba(32, 32, 32, 0.73);border-top: 8px solid #db3056;border-bottom: 4px solid #db3056; padding-top:20px; opacity: 1;">
                    <a type="button"  class="btn " href="/order" >Order Now</a>
                    <b> <p class="header-sub-title"> "Check out new Foods"</p></b>
                    </div>
                    </div> <!-- /.header-content -->
                </div>
            </div>
        </section>

@endsection()
@section('about')
 <!-- About us -->
    <br>
    <br>
        <section id="about"  class="about">
        
            <div class="wrapper">
                <div class="container-fluid">
                    <div class="row dis-table">
                        <div class="hidden-xs col-sm-6 section-bg about-bg dis-table-cell">

                        </div>
                        <div class="col-xs-12 col-sm-6 dis-table-cell">
                            <div class="section-content">
                                <h2 class="section-content-title">About us</h2>
                                <p class="section-content-para">
                                   Online Canteen Management System is a system where customers order their food and receivefood from the canteen without any delay as they can directly go and collect what they ordered without waiting for a turn or wasting time. The system requires very less time factors as compared to the manual system. The system will provide a fast and efficient automatedenvironment instead of a slow and error-prone manual system, thus reducing both the time and manpower spent in running the system.

                                </p>
                                <p class="section-content-para">
                                   Customers interact with our system directly in order to place an order, modify order, and to give feedback. We store some of the customers information in our system such as their enrollment number, email id and name. The main customer will be Students and staff of Gyalpozhing College.
                                </p>
                            </div> <!-- /.section-content -->
                        </div>
                    </div> <!-- /.row -->
                </div> <!-- /.container-fluid -->
            </div> <!-- /.wrapper -->
        </section> <!-- /#about -->
@endsection()
@section('menu')

        <!--==  7. Afordable Pricing  ==-->
        <section id="menu" style=" margin-top: -60px;" class="menu">
            <div id="w">
                <div class="pricing-filter">
                    <div class="pricing-filter-wrapper">
                        <div class="container">
                            <div class="row">
                                <div class="col-md-10 col-md-offset-1">
                                    <div class="section-header">
                                        <h2 class="pricing-title">Food Menu</h2>
                                        <ul id="filter-list" class="clearfix">
                                            <li class="filter" data-filter="all">All</li>
                                            <li class="filter" data-filter=".breakfast">Breakfast</li>
                                            <li class="filter" data-filter=".special">Special</li>
                                            <li class="filter" data-filter=".desert">Lunch</li>
                                            <li class="filter" data-filter=".dinner">Dinner</li>
                                        </ul><!-- @end #filter-list -->
                                        <br><br>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="container-fluid" >
                    <div class="row">  
                        <div class="col-md-10 col-md-offset-1">
                            <ul id="menu-pricing" class="menu-price">
                                <li class="item dinner">

                                    <a href="#">
                                        <img src="images/1.jpg" class="img-responsive" alt="Food" >
                                        <div class="menu-desc text-center">
                                            <span>
                                                <h3>Beef Sosage</h3>
                                                with rice
                                            </span>
                                        </div>
                                    </a>
                                        
                                    <h2 class="white">Nu200</h2>
                                </li>

                                <li class="item breakfast">

                                    <a href="#">
                                        <img src="images/3.jpg" class="img-responsive" alt="Food" >
                                        <div class="menu-desc">
                                            <span>
                                                <h3>Dry Chili dish</h3>
                                                with rice
                                            </span>
                                        </div>
                                    </a>
                                        
                                    <h2 class="white">Nu130</h2>
                                </li>
                                <li class="item breakfast special">

                                    <a href="#">
                                        <img src="images/pokara.jpeg" class="img-responsive" alt="Food" >
                                        <div class="menu-desc">
                                            <span>
                                                <h3>pokara</h3>
                                                Special
                                            </span>
                                        </div>
                                    </a>
                                        
                                    <h2 class="white">Nu10</h2>
                                </li>
                                <li class="item breakfast special">

                                    <a href="#">
                                        <img src="images/18.jpg" class="img-responsive" alt="Food" >
                                        <div class="menu-desc">
                                            <span>
                                                <h3>Momo</h3>
                                               special
                                            </span>
                                        </div>
                                    </a>
                                        
                                    <h2 class="white">Nu30</h2>
                                </li>
                                <li class="item breakfast">

                                    <a href="#">
                                        <img src="images/fried.jpeg" class="img-responsive" alt="Food" >
                                        <div class="menu-desc">
                                            <span>
                                                <h3>Fried rice</h3>
                                                breakfast
                                            </span>
                                        </div>
                                    </a>
                                        
                                    <h2 class="white">Nu50</h2>
                                </li>
                                <li class="item dinner">

                                    <a href="#">
                                        <img src="images/20.jpg" class="img-responsive" alt="Food" >
                                        <div class="menu-desc">
                                            <span>
                                                <h3>Chicken Dish</h3>
                                                with rice
                                            </span>
                                        </div>
                                    </a>

                                    <h2 class="white">Nu180</h2>
                                </li>
                                <li class="item desert special">

                                    <a href="#">
                                        <img src="images/21.jpeg" class="img-responsive" alt="Food" >
                                        <div class="menu-desc">
                                            <span>
                                                <h3>koka Noodles</h3>
                                                special
                                            </span>
                                        </div>
                                    </a>

                                    <h2 class="white">Nu50</h2>
                                </li>
                                <li class="item dinner">

                                    <a href="#">
                                        <img src="images/16.jpg" class="img-responsive" alt="Food" >
                                        <div class="menu-desc">
                                            <span>
                                                <h3>Kawa Datshi </h3>
                                                Avaliable
                                            </span>
                                        </div>
                                    </a>

                                    <h2 class="white">Nu130</h2>
                                </li>
                                <li class="item desert special">

                                    <a href="#">
                                        <img src="images/19.jpg" class="img-responsive" alt="Food" >
                                        <div class="menu-desc">
                                            <span>
                                                <h3>French Frie</h3>
                                                Available
                                            </span>
                                        </div>
                                    </a>
                                    
                                    <h2 class="white">Nu50</h2>
                                </li>  
                            </ul>
                        </div>   
                    </div>
                </div>

            </div> 
        </section>

@endsection()
@section('feedback')


@endsection()
