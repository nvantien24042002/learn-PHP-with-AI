<?php
get_header();
?>
<div id="main-content-wp" class="detail-product-page clearfix">
    <div class="wp-inner clearfix">
        <?php get_sidebar(); ?>
        <div id="content" class="fl-right">
            <div class="section" id="info-product-wp">
                <div class="section-detail clearfix">
                    <!-- Product Image -->
                    <div class="thumb fl-left">
                        <img src="<?php echo $product_detail['product_thumb']; ?>" alt="">
                    </div>
                    <!-- Product Information -->
                    <div class="detail fl-right">
                        <!-- Product Title -->
                        <h3 class="title">
                            <?php echo $product_detail['product_title']; ?>
                        </h3>
                        <!-- Product Price -->
                        <p class="price">
                            <?php echo format_price($product_detail['price']); ?>đ
                        </p>
                        <!-- Product Code -->
                        <p class="product-code">
                            Mã sản phẩm:
                            <span>
                                <?php echo $product_detail['code']; ?>
                            </span>
                        </p>
                        <!-- Short Description -->
                        <div class="desc-short">
                            <h5>Mô tả sản phẩm:</h5>
                            <p>
                                <?php echo $product_detail['product_desc']; ?>
                            </p>
                        </div>
                        <!-- Quantity + Add Cart -->
                        <div class="num-order-wp">
                            <span>Số lượng:</span>
                            <input
                                type="text"
                                id="num-order"
                                name="num-order"
                                value="1"
                            >
                            <a
                                href="<?php echo $product_detail['url_add_cart']; ?>"
                                title=""
                                class="add-to-cart"
                            >
                                Thêm giỏ hàng
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Product Content -->
            <div class="section" id="desc-wp">
                <div class="section-head">
                    <h3 class="section-title">
                        Chi tiết sản phẩm
                    </h3>
                </div>
                <div class="section-detail">
                    <?php echo $product_detail['product_content']; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
get_footer();
?>