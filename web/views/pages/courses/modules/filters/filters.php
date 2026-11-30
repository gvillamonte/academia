 <!-- =====================================
                Filter
                ====================================== -->

                <div class="col-lg-3 filter-area">
                    <div class="card">
                        <a href="javascript::" style="color: unset;">
                            <div class="card-header filter-card-header" id="headingOne" data-bs-toggle="collapse"
                                data-bs-target="#collapseFilter" aria-expanded="true" aria-controls="collapseFilter">
                                <h6 class="mb-0">
                                    Filter <i class="fas fa-sliders-h" style="float: right;"></i>
                                </h6>
                            </div>
                        </a>
                        <div id="collapseFilter" class="collapse show" aria-labelledby="headingOne"
                            data-bs-parent="#accordion">
                            <div class="card-body pt-0">
                                <div class="filter_type">
                                    <h6>Categories</h6>
                                    <ul>
                                        <li class="ms-2">
                                            <div class="">
                                                <input type="radio" id="category_all" name="sub_category"
                                                    class="categories custom-radio" value="all">
                                                <label for="category_all">All category</label>
                                            </div>
                                        </li>
                                        <li class="">
                                            <div class="">
                                                <input type="radio" id="category-1" name="sub_category"
                                                    class="categories custom-radio" value="lorem">
                                                <label for="category-1">lorem</label>
                                            </div>
                                        </li>
                                        <li class="ms-2">
                                            <div class="">
                                                <input type="radio" id="sub_category-2" name="sub_category"
                                                    class="categories custom-radio" value="ipsum" checked>
                                                <label for="sub_category-2">ipsum</label>
                                            </div>
                                        </li>
                                    </ul>
                                    <a href="javascript::" id="city-toggle-btn"
                                        onclick="showToggle(this, 'hidden-categories')" style="font-size: 12px;"></a>
                                </div>
                                <hr>
                                <div class="filter_type">
                                    <div class="mb-3">
                                        <h6>Price</h6>
                                        <ul>
                                            <li>
                                                <div class="">
                                                    <input type="radio" id="price_all" name="price"
                                                        class="prices custom-radio" value="all" checked>
                                                    <label for="price_all">All</label>
                                                </div>
                                                <div class="">
                                                    <input type="radio" id="price_free" name="price"
                                                        class="prices custom-radio" value="free">
                                                    <label for="price_free">Free</label>
                                                </div>
                                                <div class="">
                                                    <input type="radio" id="price_paid" name="price"
                                                        class="prices custom-radio" value="paid">
                                                    <label for="price_paid">Paid</label>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <hr>
                                <div class="filter_type">
                                    <h6>Level</h6>
                                    <ul>
                                        <li>
                                            <div class="">
                                                <input type="radio" id="all" name="level" class="level custom-radio"
                                                    value="all" checked>
                                                <label for="all">All</label>
                                            </div>
                                            <div class="">
                                                <input type="radio" id="beginner" name="level"
                                                    class="level custom-radio" value="beginner">
                                                <label for="beginner">Beginner</label>
                                            </div>
                                            <div class="">
                                                <input type="radio" id="advanced" name="level"
                                                    class="level custom-radio" value="advanced">
                                                <label for="advanced">Advanced</label>
                                            </div>
                                            <div class="">
                                                <input type="radio" id="intermediate" name="level"
                                                    class="level custom-radio" value="intermediate">
                                                <label for="intermediate">Intermediate</label>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                                <hr>
                                <div class="filter_type">
                                    <h6>Language</h6>
                                    <ul>
                                        <li>
                                            <div class="">
                                                <input type="radio" id="all_language" name="language"
                                                    class="languages custom-radio" value="all" checked>
                                                <label for="all_language">All</label>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="">
                                                <input type="radio" id="language_english" name="language"
                                                    class="languages custom-radio" value="english">
                                                <label for="language_english">English</label>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                                <hr>
                                <div class="filter_type">
                                    <h6>Ratings</h6>
                                    <ul>
                                        <li>
                                            <div class="">
                                                <input type="radio" id="all_rating" name="rating"
                                                    class="ratings custom-radio" value="all" checked>
                                                <label for="all_rating">All</label>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="">
                                                <input type="radio" id="rating_1" name="rating"
                                                    class="ratings custom-radio" value="1">
                                                <label for="rating_1">
                                                    <i class="fas fa-star" style="color: #f4c150;"></i>
                                                    <i class="far fa-star" style="color: #dedfe0;"></i>
                                                    <i class="far fa-star" style="color: #dedfe0;"></i>
                                                    <i class="far fa-star" style="color: #dedfe0;"></i>
                                                    <i class="far fa-star" style="color: #dedfe0;"></i>
                                                </label>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="">
                                                <input type="radio" id="rating_2" name="rating"
                                                    class="ratings custom-radio" value="2">
                                                <label for="rating_2">
                                                    <i class="fas fa-star" style="color: #f4c150;"></i>
                                                    <i class="fas fa-star" style="color: #f4c150;"></i>
                                                    <i class="far fa-star" style="color: #dedfe0;"></i>
                                                    <i class="far fa-star" style="color: #dedfe0;"></i>
                                                    <i class="far fa-star" style="color: #dedfe0;"></i>
                                                </label>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="">
                                                <input type="radio" id="rating_3" name="rating"
                                                    class="ratings custom-radio" value="3">
                                                <label for="rating_3">
                                                    <i class="fas fa-star" style="color: #f4c150;"></i>
                                                    <i class="fas fa-star" style="color: #f4c150;"></i>
                                                    <i class="fas fa-star" style="color: #f4c150;"></i>
                                                    <i class="far fa-star" style="color: #dedfe0;"></i>
                                                    <i class="far fa-star" style="color: #dedfe0;"></i>
                                                </label>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="">
                                                <input type="radio" id="rating_4" name="rating"
                                                    class="ratings custom-radio" value="4">
                                                <label for="rating_4">
                                                    <i class="fas fa-star" style="color: #f4c150;"></i>
                                                    <i class="fas fa-star" style="color: #f4c150;"></i>
                                                    <i class="fas fa-star" style="color: #f4c150;"></i>
                                                    <i class="fas fa-star" style="color: #f4c150;"></i>
                                                    <i class="far fa-star" style="color: #dedfe0;"></i>
                                                </label>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="">
                                                <input type="radio" id="rating_5" name="rating"
                                                    class="ratings custom-radio" value="5">
                                                <label for="rating_5">
                                                    <i class="fas fa-star" style="color: #f4c150;"></i>
                                                    <i class="fas fa-star" style="color: #f4c150;"></i>
                                                    <i class="fas fa-star" style="color: #f4c150;"></i>
                                                    <i class="fas fa-star" style="color: #f4c150;"></i>
                                                    <i class="fas fa-star" style="color: #f4c150;"></i>
                                                </label>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
