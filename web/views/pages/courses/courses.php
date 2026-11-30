<?php

include "modules/breadcrumb/breadcrumb.php";
?>
 <!-- =====================================
    Course Content
    ====================================== -->

    <section class="category-course-list-area">

        <div class="container">
            <div class="category-filter-box filter-box clearfix">
                <span>Showing on this page : 1</span>
                <a href="courses.html" style="float: right; font-size: 19px; margin-left: 5px;"><i
                        class="fas fa-th"></i></a>
                <a href="courses-list.html" style="float: right; font-size: 19px;"><i class="fas fa-th-list"></i></a>
                <a href="courses.html" style="float: right; font-size: 19px; margin-right: 5px;"><i
                        class="fas fa-sync-alt"></i></a>
            </div>

            <div class="row">

            	<?php

                include "modules/filters/filters.php";
            	include "modules/grid/grid.php";
            	//include "modules/list/list.php";

                ?>
		</div>
	</div>

</section>