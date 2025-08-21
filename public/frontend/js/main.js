jQuery(document).ready(function($) {
    new App();
    jQuery('.swipebox').click(function(e) {
        jQuery.swipebox(imgs());
        e.preventDefault();
    });
    function imgs() {
        var th = jQuery('.profile-thumbs li');
        var arr = [];
        var firstImg = jQuery('.swipebox').attr('href');
        for (var i = 0; i <= th.length; i++) {
            var obj = {};
            var current = jQuery(th[i]).find('img').attr('data-origin');
            if (firstImg != current && !!current) {
                obj['href'] = current;
                arr.push(obj);
            }
        }
        obj['href'] = firstImg;
        arr.unshift(obj);
        return arr;
    }
    jQuery('a[data-reveal-id]').on('click', function(e) {
        var modalLocation = jQuery(this).attr('data-reveal-id');
        jQuery('#' + modalLocation).reveal($(this).data());
        e.preventDefault();
    });
});
var App = function() {
    this.info_ico = jQuery('.info-ico');
    this.tooltipElem = jQuery('[data-tooltip]');
    this.nav_open = jQuery('#nav-toggle');
    this.init();
};
App.prototype.init = function() {
    this.info_ico.on('click', this.info);
    this.tooltipElem.on('click', this.tooltip);
    this.nav_open.on('click', this.menu);
    jQuery('.up').on('click', function() {
        jQuery('html, body').animate({
            scrollTop: 0
        }, 'slow');
        return false;
    });
    jQuery('.question').on('click', function() {
        jQuery(this).parent().find('.answer').slideToggle();
    });
    var gallery = new Gallery({
        container: '.item-photos',
        largeImg: '.big-photo',
        thumbs: '.thumbs'
    });
    var galleryProfile = new Gallery({
        container: '.profile-gallery',
        largeImg: '.profile-bigImage',
        thumbs: '.profile-thumbs'
    });
    var isOperaMini = (navigator.userAgent.indexOf('Opera Mini') > -1);
    if (isOperaMini) {
        addClassOpera(['.label_medical', '.label_new', '.label_photo', '.vip-hot', '.vip', '.extra', '.info-ico', '.comments-count']);
    }
    function addClassOpera(args) {
        for (var i = 0; i <= args.length; i++) {
            jQuery(args[i]).addClass('opera');
        }
    }
}
;
App.prototype.menu = function() {
    var nav = '.nav2';
    jQuery('.nav-menu').slideToggle();
}
;
App.prototype.info = function() {
    var that = jQuery(this);
    var elem = jQuery(this).closest('.item').find('.info-bl');
    if (elem.hasClass('is-open')) {
        closeInfo();
    } else {
        openInfo();
    }
    function openInfo() {
        that.addClass('is-open');
        elem.addClass('is-open').slideDown();
        document.addEventListener('click', closeDocumentClick);
    }
    function closeInfo() {
        that.removeClass('is-open');
        elem.removeClass('is-open').slideUp();
        document.removeEventListener('click', closeDocumentClick);
    }
    function closeDocumentClick(e) {
        var target = jQuery(e.target);
        if (!target.is('.info-ico'))
            closeInfo();
    }
}
;
App.prototype.tooltip = function(e) {
    var that = this;
    var target = jQuery(e.target);
    var tooltipData = jQuery(this).attr('data-tooltip');
    var tooltip = '.tooltip';
    var tooltipLabel = jQuery('[data-tooltip]');
    if (target.is(tooltipLabel)) {
        if (jQuery(tooltip).length != 0) {
            jQuery(tooltip).remove();
        }
        addTooltip();
    } else {
        removeTooltip();
    }
    function addTooltip() {
        var tooltipDiv = document.createElement('div');
        tooltipDiv.className = 'tooltip';
        tooltipDiv.innerHTML = tooltipData;
        document.body.appendChild(tooltipDiv);
        var coords = that.getBoundingClientRect();
        var left = coords.left + (that.offsetWidth - tooltipDiv.offsetWidth) / 2;
        if (left < 0)
            left = 0;
        var top = coords.top - tooltipDiv.offsetHeight - 5;
        if (top < 0)
            top = coords.top + that.offsetHeight + 5;
        jQuery(tooltipDiv).css({
            left: left + 'px',
            top: top + 'px'
        });
        document.addEventListener('click', tooltipDocumentClick);
    }
    function removeTooltip() {
        jQuery(tooltip).remove();
        document.removeEventListener('click', tooltipDocumentClick);
    }
    jQuery(window).scroll(function() {
        if (jQuery(tooltip).length)
            removeTooltip();
    });
    function tooltipDocumentClick(e) {
        var elem = jQuery(e.target);
        if (!elem.is(tooltipLabel)) {
            removeTooltip();
        }
    }
}
;
function Gallery(op) {
    var thumbs = op.thumbs;
    var largeImg = op.largeImg;
    var container = op.container;
    jQuery(container).each(function() {
        var th = jQuery(this).find('.thumbs .active img').attr('data-src');
        jQuery(this).find(largeImg).attr('src', th);
    });
    jQuery(thumbs).on('click', 'li', function() {
        jQuery(this).parent().find('li').removeClass('active');
        jQuery(this).addClass('active');
        var newLargeImg = jQuery(this).closest(container).find(largeImg);
        var swipeLink = jQuery(this).closest(container).find('.swipebox');
        var thumbImg = jQuery(this).find('img').attr('data-src');
        var swipeImgLink = jQuery(this).find('img').attr('data-origin');
        newLargeImg.attr('src', thumbImg);
        swipeLink.attr('href', swipeImgLink);
    });
}
(function($) {
    $.fn.reveal = function(options) {
        var defaults = {
            animation: 'fadeAndPop',
            animationspeed: 300,
            closeonbackgroundclick: true,
            dismissmodalclass: 'close-reveal-modal'
        };
        var options = $.extend({}, defaults, options);
        return this.each(function() {
            var modal = $(this)
              , topMeasure = parseInt(modal.css('top'))
              , topOffset = modal.height() + topMeasure
              , locked = false
              , modalBG = $('.reveal-modal-bg');
            if (modalBG.length == 0) {
                modalBG = $('<div class="reveal-modal-bg" />').insertAfter(modal);
            }
            modal.bind('reveal:open', function() {
                modalBG.unbind('click.modalEvent');
                $('.' + options.dismissmodalclass).unbind('click.modalEvent');
                if (!locked) {
                    lockModal();
                    if (options.animation == "fadeAndPop") {
                        modal.css({
                            'top': $(document).scrollTop() - topOffset,
                            'opacity': 0,
                            'visibility': 'visible'
                        });
                        modalBG.fadeIn(options.animationspeed / 2);
                        modal.delay(options.animationspeed / 2).animate({
                            "top": $(document).scrollTop() + topMeasure + 'px',
                            "opacity": 1
                        }, options.animationspeed, unlockModal());
                    }
                    if (options.animation == "fade") {
                        modal.css({
                            'opacity': 0,
                            'visibility': 'visible',
                            'top': $(document).scrollTop() + topMeasure
                        });
                        modalBG.fadeIn(options.animationspeed / 2);
                        modal.delay(options.animationspeed / 2).animate({
                            "opacity": 1
                        }, options.animationspeed, unlockModal());
                    }
                    if (options.animation == "none") {
                        modal.css({
                            'visibility': 'visible',
                            'top': $(document).scrollTop() + topMeasure
                        });
                        modalBG.css({
                            "display": "block"
                        });
                        unlockModal()
                    }
                }
                modal.unbind('reveal:open');
            });
            modal.bind('reveal:close', function() {
                if (!locked) {
                    lockModal();
                    if (options.animation == "fadeAndPop") {
                        modalBG.delay(options.animationspeed).fadeOut(options.animationspeed);
                        modal.animate({
                            "top": $(document).scrollTop() - topOffset + 'px',
                            "opacity": 0
                        }, options.animationspeed / 2, function() {
                            modal.css({
                                'top': topMeasure,
                                'opacity': 1,
                                'visibility': 'hidden'
                            });
                            unlockModal();
                        });
                    }
                    if (options.animation == "fade") {
                        modalBG.delay(options.animationspeed).fadeOut(options.animationspeed);
                        modal.animate({
                            "opacity": 0
                        }, options.animationspeed, function() {
                            modal.css({
                                'opacity': 1,
                                'visibility': 'hidden',
                                'top': topMeasure
                            });
                            unlockModal();
                        });
                    }
                    if (options.animation == "none") {
                        modal.css({
                            'visibility': 'hidden',
                            'top': topMeasure
                        });
                        modalBG.css({
                            'display': 'none'
                        });
                    }
                }
                modal.unbind('reveal:close');
            });
            modal.trigger('reveal:open');
            var closeButton = $('.' + options.dismissmodalclass).bind('click.modalEvent', function() {
                modal.trigger('reveal:close')
            });
            if (options.closeonbackgroundclick) {
                modalBG.css({
                    "cursor": "pointer"
                });
                modalBG.bind('click.modalEvent', function() {
                    modal.trigger('reveal:close')
                });
            }
            $('body').keyup(function(e) {
                if (e.which === 27) {
                    modal.trigger('reveal:close');
                }
            });
            function unlockModal() {
                locked = false;
            }
            function lockModal() {
                locked = true;
            }
        });
    }
    ;
}
)(jQuery);
