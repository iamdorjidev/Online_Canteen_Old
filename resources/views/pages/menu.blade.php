@extends('layouts.app')

@section('menu')

        <!--==  7. Afordable Pricing  ==-->
        <section style=" margin-top: 40px;" id="menu" class="menu">
            <div id="w">
                <div class="pricing-filter">
                    <div class="pricing-filter-wrapper">
                        <div class="container">
                            <div class="row">
                                <div class="col-md-10 col-md-offset-1">
                                    <div class="section-header">
                                        <h2 class="pricing-title"><b>Food Menu</b></h2>
                                        <ul id="filter-list" class="clearfix">
                                            <li class="filter" data-filter="all">All</li>
                                            <li class="filter" data-filter=".breakfast">Breakfast</li>
                                            <li class="filter" data-filter=".special">Special</li>
                                            <li class="filter" data-filter=".desert">Lunch</li>
                                            <li class="filter" data-filter=".dinner">Dinner</li>
                                        </ul><!-- @end #filter-list -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="container-fluid">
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