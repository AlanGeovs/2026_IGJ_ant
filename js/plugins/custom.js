function initialize() {
    var e,
        t = "custom_style",
        o = { zoom: 13, scrollwheel: !1, center: new google.maps.LatLng(40.674389, -73.9455), mapTypeControlOptions: { mapTypeIds: [google.maps.MapTypeId.ROADMAP, t] }, mapTypeId: t };
    e = new google.maps.Map(document.getElementById("map-canvas"), o);
    var l = new google.maps.StyledMapType(
        [
            { stylers: [{ hue: "#f9f9f9" }, { visibility: "simplified" }, { gamma: 0.7 }, { saturation: -200 }, { lightness: 15 }, { weight: 0.6 }] },
            { featureType: "road", elementType: "geometry", stylers: [{ lightness: 30 }, { visibility: "simplified" }] },
            { elementType: "labels", stylers: [{ visibility: "on" }] },
            { featureType: "water", stylers: [{ color: "#ffffff" }] },
        ],
        { name: "Custom Style" }
    );
    e.mapTypes.set(t, l);
}
jQuery(document).ready(function (e) {
    "use strict";
    if (e(".kode_wrapper").length) {
        var t = e("#header").height();
        e(window).on("load scroll", function () {
            e(window).scrollTop() > t + 30 ? e("#header").addClass("downscrolled") : e("#header").removeClass("downscrolled"), 145 < e(window).scrollTop() ? e("#header").addClass("upscrolled") : e("#header").removeClass("upscrolled");
        });
    }
    if (
        (e(".verGaleria").length && e(".verGaleria").magnificPopup({ type: "image", gallery: { enabled: !0 } }),
        e(".owl-slider-carousel").length && e(".owl-slider-carousel").owlCarousel({ items: 3, itemsDesktop: [1e3, 3], itemsDesktopSmall: [900, 2], itemsTablet: [600, 1], itemsMobile: !1 }),
        e("#owl-demo-main").length && e("#owl-demo-main").owlCarousel({ items: 1, itemsDesktop: [1e3, 1], itemsDesktopSmall: [900, 1], itemsTablet: [600, 1], itemsMobile: !1, autoPlay: 5e3, slideSpeed: 500, stopOnHover: !0 }),
        e("#owl-demo-blog").length &&
            (e("#owl-demo-blog").owlCarousel({ items: 1, itemsDesktop: [1e3, 1], itemsDesktopSmall: [900, 1], itemsTablet: [600, 1], itemsMobile: !1 }),
            e(".next").on("click", function () {
                owl.trigger("owl.next");
            }),
            e(".prev").on("click", function () {
                owl.trigger("owl.prev");
            })),
        e("#owl-demo-8").length && e("#owl-demo-8").owlCarousel({ items: 4, itemsDesktop: [1e3, 3], itemsDesktopSmall: [900, 3], itemsTablet: [600, 1], itemsMobile: !1, navigation: !0 }),
        e("#owl-demo-1").length &&
            (e("#owl-demo-1").owlCarousel({ items: 2, itemsDesktop: [1e3, 2], itemsDesktopSmall: [900, 2], itemsTablet: [600, 1], itemsMobile: [400, 1], autoPlay: 3e3, slideSpeed: 500, stopOnHover: !0 }),
            e(".next").on("click", function () {
                owl.trigger("owl.next");
            }),
            e(".prev").on("click", function () {
                owl.trigger("owl.prev");
            }),
            e(".play").on("click", function () {
                owl.trigger("owl.play", 1e3);
            }),
            e(".stop").on("click", function () {
                owl.trigger("owl.stop");
            })),
        e("#owl-demo-9").length &&
            (e("#owl-demo-9").owlCarousel({ items: 2, itemsDesktop: [1e3, 2], itemsDesktopSmall: [900, 2], itemsTablet: [600, 1], itemsMobile: [400, 1], autoPlay: 3e3, slideSpeed: 500, stopOnHover: !0 }),
            e(".next").on("click", function () {
                owl.trigger("owl.next");
            }),
            e(".prev").on("click", function () {
                owl.trigger("owl.prev");
            }),
            e(".play").on("click", function () {
                owl.trigger("owl.play", 1e3);
            }),
            e(".stop").on("click", function () {
                owl.trigger("owl.stop");
            })),
        e("#owl-demo-16").length &&
            (e("#owl-demo-16").owlCarousel({ items: 1, itemsDesktop: [1e3, 2], itemsDesktopSmall: [900, 2], itemsTablet: [600, 1], itemsMobile: [400, 1], autoPlay: 3e3, slideSpeed: 500, stopOnHover: !0 }),
            e(".next").on("click", function () {
                owl.trigger("owl.next");
            }),
            e(".prev").on("click", function () {
                owl.trigger("owl.prev");
            }),
            e(".play").on("click", function () {
                owl.trigger("owl.play", 1e3);
            }),
            e(".stop").on("click", function () {
                owl.trigger("owl.stop");
            })),
        e("#owl-demo-23").length && e("#owl-demo-23").owlCarousel({ autoPlay: 3e3, items: 1, itemsDesktop: [1e3, 1], itemsDesktopSmall: [900, 1], itemsTablet: [600, 1], itemsMobile: !1 }),
        e("#select-menu").length && e("#select-menu").selectbox(),
        // e("select").length && e("select").selectric(),
        e("#news").length && e("#news").vTicker(),
        e("#simple-menu").length && e("#simple-menu").sidr(),
        e("#responsive-menu-button").length &&
            (e("#responsive-menu-button").sidr({ name: "sidr-main", source: "#navigation" }),
            e("html").on("click", function (t) {
                e.sidr("close", "sidr-main");
            })),
        e(".countdown").length && e(".countdown").downCount({ date: "08/08/2016 12:00:00", offset: 1 }),
        e(".counter").length && e(".counter").counterUp({ delay: 10, time: 1e3 }),
        e(".bxslider").length && e(".bxslider").bxSlider({ pagerCustom: "#bx-pager" }),
        e(".progressbar").length &&
            e(".progressbar").each(function () {
                var t = e(this),
                    o = t.attr("data-perc"),
                    l = parseInt(Math.round(5.56 * o), 10);
                function i() {
                    var e = t.find(".bar").css("width"),
                        o = Math.round(parseInt(e) / 5.56, 10),
                        l = (parseInt(e), 10);
                    t.find(".label").css("left", l), t.find(".perc").text(o + "%");
                }
                t.find(".bar").animate({ width: l }, 25 * o), t.find(".label").append('<div class="perc"></div>'), i(), setInterval(i, 0);
            }),
        e("#filterable-item-holder-1").length &&
            jQuery(window).load(function () {
                var t = jQuery("#filterable-item-holder-1");
                t.children().css("position", "relative"),
                    t.masonry({ singleMode: !0, itemSelector: ".filterable-item:not(.hide)", animate: !0, animationOptions: { duration: 800, queue: !1 } }),
                    jQuery(window).resize(function () {
                        var e = t.children().filter(":first")();
                        t.masonry({ columnWidth: e, singleMode: !0, itemSelector: ".filterable-item:not(.hide)", animate: !0, animationOptions: { duration: 800, queue: !1 } });
                    }),
                    jQuery("ul#filterable-item-filter-1 a").on("click", function (o) {
                        jQuery(this).addClass("active"), jQuery(this).parents("li").siblings().children("a").removeClass("active"), o.preventDefault();
                        var l = jQuery(this).attr("data-value");
                        "All" == l || 0 == e(this).parent().index()
                            ? t.children().each(function () {
                                  e(this).hasClass("hide") && (e(this).removeClass("hide"), e(this).fadeIn());
                              })
                            : (t
                                  .children()
                                  .not("." + l)
                                  .each(function () {
                                      e(this).hasClass("hide") || (e(this).addClass("hide"), e(this).fadeOut());
                                  }),
                              t.children("." + l).each(function () {
                                  e(this).hasClass("hide") && (e(this).removeClass("hide"), e(this).fadeIn());
                              })),
                            t.masonry();
                    });
            }),
        e("area[data-rel^='prettyPhoto']").length && e("area[data-rel^='prettyPhoto']").prettyPhoto(),
        e(".edu_masonery_thumb a[data-rel^='prettyPhoto']").length &&
            (e(".edu_masonery_thumb:first a[data-rel^='prettyPhoto']").prettyPhoto({ animation_speed: "normal", theme: "light_square", slideshow: 3e3, autoplay_slideshow: !0 }),
            e(".edu_masonery_thumb:gt(0) a[data-rel^='prettyPhoto']").prettyPhoto({})),
        e(".gallery a[rel^='prettyPhoto']").length &&
            (e(".gallery:first a[rel^='prettyPhoto']").prettyPhoto({ animation_speed: "normal", theme: "light_square", slideshow: 3e3, autoplay_slideshow: !0 }), e(".gallery:gt(0) a[rel^='prettyPhoto']").prettyPhoto({})),
        e(".show").on("click", function () {
            e(".searchform").slideToggle("slow", function () {});
        }),
        e("#map-canvas").length && google.maps.event.addDomListener(window, "load", initialize),
        e(".defaultCountdown").length)
    ) {
        var o = new Date();
        (o = new Date(o.getFullYear() + 1, 0, 1)), e(".defaultCountdown").countdown({ until: o });
    }
});
