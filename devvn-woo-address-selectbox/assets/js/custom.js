jQuery(document).ready(function ($) {
  $("#billing_city").on("select2:select select2-selecting", function (e) {
    console.log("change");
    $(this).trigger("change");
    setTimeout(() => {
      if (jQuery("form.checkout").length > 0) {
        jQuery(document.body).trigger("update_checkout");
        jQuery(document.body).trigger("woocommerce_update_checkout");
      }
    }, 500);
  });
});
