<?php 
extract($_REQUEST);
include "includes/dbstring.php";
?>
<?php include"header-link.php";?>
<body>
<?php include"header.php";?>
    <div class="container">
        <div class="row margin-lg-100t margin-lg-100b margin-md-80t margin-md-90b margin-sm-50t margin-sm-70b margin-xs-20t margin-xs-40b">
            <div class="col-sm-12 ">
                <div class="headings-wrap load-fade">
                    <div class="container">
                        <div class="row">
                            <div class="headings classic_text ">
                                <img src="images/decor.png" class="icon fade-up transition-0" alt="">
                                <h3 class="title fade-up transition-1">RECENT PROJECTS</h3>
                                <h5 class="subtitle fade-up transition-2">Happy moments from happy clients</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="conrainer-full">
        <div class="row">
            <div class="col-sm-12">
                <div class="tg-grid-wrapper wiso-portfolio-2 portfolio-masonry  tg-txt" id="grid-3158"
                     data-version="2.6.0">
                    <div class="tg-grid-sizer"></div>
                    <div class="tg-gutter-sizer"></div>
                    <div class="tg-grid-holder tg-layout-masonry" data-name="Wiso Portfolio 2" data-style="masonry" data-row="1" data-layout="vertical" data-rtl="" data-fitrows="" data-filtercomb="" data-filterlogic="AND" data-filterload="" data-sortbyload="" data-orderload="false" data-fullwidth="1" data-fullheight="null" data-gutters="[[320,50],[480,50],[767,50],[980,50],[1200,50],[9999,100]]" data-slider='{"itemNav":"null","swingSpeed":0.1,"cycleBy":"null","cycle":5000,"startAt":1}' data-ratio="1.00" data-cols="[[320,1],[480,1],[767,1],[980,3],[1200,3],[9999,3]]" data-rows="[[320,200],[480,200],[767,220],[980,220],[1200,240],[9999,240]]" data-animation='{&quot;name&quot;:&quot;Fade in&quot;,&quot;visible&quot;:&quot;&quot;,&quot;hidden&quot;:&quot;&quot;}' data-transition="700ms" data-ajaxmethod="load_more" data-ajaxdelay="100" data-preloader="" data-itemdelay="100" data-gallery="" data-ajax="">
                        <?php 
                        $gallery_ry = mysqli_query($conn,"select * from `photo_gallery` where `status`='1' order by `sorting_order` ASC");
                        if(mysqli_num_rows($gallery_ry)){
                        while($gallery_fetch = mysqli_fetch_array($gallery_ry)){
                        ?>
                        <article class="tg-item tg-post-3155 tg-iso-2 f21 f43" data-row="1" data-col="1">
                            <div class="tg-item-inner">
                                <div class="tg-item-media-holder tg-light">
                                    <div class="tg-item-media-inner">
                                        <img class="tg-item-image" alt="<?php echo $gallery_fetch['product_name'];?>" src="<?php echo $site_path;?>uploads/<?php echo $gallery_fetch['image'];?>">
                                    </div>
                                    <div class="tg-item-media-content ">
                                        <div class="tg-item-overlay"></div>
                                        <div class="tg-center-holder">
                                            <div class="tg-center-inner">
                                                <a id="tolb-31583155" class="tg-media-button tg-element-3 gallery-btn"
                                                   data-tolb-src="<?php echo $site_path;?>uploads/<?php echo $gallery_fetch['image'];?>" data-tolb-type="image"
                                                   data-tolb-alt="Petr-ovralov-239614"><i class="tg-icon-add-2"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tg-item-content-holder tg-dark image-format" data-position="bottom">
                                    <div class="tg-item-clear"></div>
                                </div>
                            </div>
                        </article>
                        <?php } } else { ?>
                        <p>Gallery Coming Soon...</p>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>

    </div>
    
<?php include"footer.php";?>
