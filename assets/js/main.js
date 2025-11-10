/**
 * DragonStone E-Commerce Platform
 * Main JavaScript File
 */

(function($) {
    'use strict';

    // Navbar scroll effect
    $(window).on('scroll', function() {
        if ($(window).scrollTop() > 50) {
            $('.navbar').addClass('scrolled');
        } else {
            $('.navbar').removeClass('scrolled');
        }

        // Back to top button
        if ($(window).scrollTop() > 300) {
            $('.back-to-top').addClass('visible');
        } else {
            $('.back-to-top').removeClass('visible');
        }
    });

    // Back to top button click
    $('.back-to-top').on('click', function() {
        $('html, body').animate({ scrollTop: 0 }, 600);
    });

    // Search overlay toggle with navbar animation
    $('#searchToggle').on('click', function() {
        $('.navbar').addClass('search-active');
        $('#searchOverlay').addClass('active');
        
        // Hide other navbar elements
        $('.navbar-brand, .navbar-menu, .navbar-actions > *:not(#searchToggle)').fadeOut(300);
        
        setTimeout(function() {
            $('#searchInput').focus();
        }, 300);
    });

    $('#searchClose').on('click', function() {
        $('#searchOverlay').removeClass('active');
        $('.navbar').removeClass('search-active');
        
        // Show navbar elements again
        setTimeout(function() {
            $('.navbar-brand, .navbar-menu, .navbar-actions > *').fadeIn(300);
        }, 200);
    });

    // Close search on escape key
    $(document).on('keydown', function(e) {
        if (e.key === 'Escape') {
            $('#searchOverlay').removeClass('active');
            $('#mobileMenu').removeClass('active');
            $('#mobileMenuToggle').removeClass('active');
        }
    });

    // User menu dropdown toggle
    $('#userMenuToggle').on('click', function(e) {
        e.stopPropagation();
        $('#userDropdown').toggleClass('active');
    });

    // Close user dropdown when clicking outside
    $(document).on('click', function(e) {
        if (!$(e.target).closest('.user-menu').length) {
            $('#userDropdown').removeClass('active');
        }
    });

    // Mobile menu toggle
    $('#mobileMenuToggle').on('click', function() {
        $(this).toggleClass('active');
        $('#mobileMenu').toggleClass('active');
        $('body').toggleClass('menu-open');
    });

    $('#mobileMenuClose').on('click', function() {
        $('#mobileMenu').removeClass('active');
        $('#mobileMenuToggle').removeClass('active');
        $('body').removeClass('menu-open');
    });

    // Mobile submenu toggle
    $('.mobile-submenu-toggle').on('click', function() {
        $(this).parent('.mobile-submenu').toggleClass('active');
    });

    // Newsletter form submission
    $('#newsletterForm').on('submit', function(e) {
        e.preventDefault();
        var email = $(this).find('input[name="email"]').val();
        
        // Simple validation
        if (email && isValidEmail(email)) {
            // Here you would normally send to server
            alert('Thank you for subscribing!');
            $(this).find('input[name="email"]').val('');
        } else {
            alert('Please enter a valid email address.');
        }
    });

    // Email validation helper
    function isValidEmail(email) {
        var regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return regex.test(email);
    }

    // Animate numbers on scroll (for stats)
    function animateValue(element, start, end, duration) {
        var range = end - start;
        var current = start;
        var increment = end > start ? 1 : -1;
        var stepTime = Math.abs(Math.floor(duration / range));
        var timer = setInterval(function() {
            current += increment * Math.ceil(range / 100);
            if ((increment > 0 && current >= end) || (increment < 0 && current <= end)) {
                current = end;
                clearInterval(timer);
            }
            $(element).text(current.toLocaleString());
        }, stepTime);
    }

    // Trigger number animation when in viewport
    var animated = false;
    $(window).on('scroll', function() {
        if (!animated) {
            $('.stat-number').each(function() {
                var elementTop = $(this).offset().top;
                var elementBottom = elementTop + $(this).outerHeight();
                var viewportTop = $(window).scrollTop();
                var viewportBottom = viewportTop + $(window).height();

                if (elementBottom > viewportTop && elementTop < viewportBottom) {
                    var target = parseInt($(this).data('target'));
                    if (target) {
                        animateValue(this, 0, target, 2000);
                        animated = true;
                    }
                }
            });
        }
    });

    // Smooth scroll for anchor links
    $('a[href^="#"]').on('click', function(e) {
        var target = $(this.getAttribute('href'));
        if (target.length) {
            e.preventDefault();
            $('html, body').stop().animate({
                scrollTop: target.offset().top - 80
            }, 1000);
        }
    });

    // Add to cart functionality (will be enhanced with AJAX)
    $(document).on('click', '.add-to-cart-btn', function(e) {
        e.preventDefault();
        var productId = $(this).data('product-id');
        var quantity = $(this).closest('.product-actions').find('.quantity-input').val() || 1;
        
        $.ajax({
            url: 'api/cart.php',
            method: 'POST',
            data: {
                action: 'add',
                product_id: productId,
                quantity: quantity
            },
            success: function(response) {
                if (response.success) {
                    // Update cart count
                    $('.cart-badge').text(response.cart_count);
                    // Show success message
                    showNotification('Product added to cart!', 'success');
                } else {
                    showNotification(response.message || 'Error adding to cart', 'error');
                }
            },
            error: function() {
                showNotification('Error adding to cart', 'error');
            }
        });
    });

    // Notification system
    function showNotification(message, type) {
        var notification = $('<div class="notification notification-' + type + '">' + message + '</div>');
        $('body').append(notification);
        
        setTimeout(function() {
            notification.addClass('show');
        }, 100);
        
        setTimeout(function() {
            notification.removeClass('show');
            setTimeout(function() {
                notification.remove();
            }, 300);
        }, 3000);
    }

    // Quantity input controls
    $(document).on('click', '.qty-btn-minus', function() {
        var input = $(this).siblings('.quantity-input');
        var currentVal = parseInt(input.val());
        if (currentVal > 1) {
            input.val(currentVal - 1).trigger('change');
        }
    });

    $(document).on('click', '.qty-btn-plus', function() {
        var input = $(this).siblings('.quantity-input');
        var currentVal = parseInt(input.val());
        var max = parseInt(input.attr('max')) || 999;
        if (currentVal < max) {
            input.val(currentVal + 1).trigger('change');
        }
    });

    // Image gallery/lightbox (for product detail page)
    $(document).on('click', '.product-gallery-thumb', function() {
        var newSrc = $(this).data('image');
        $('.product-gallery-main img').attr('src', newSrc);
        $('.product-gallery-thumb').removeClass('active');
        $(this).addClass('active');
    });

    // Filter toggle (for products page)
    $('.filter-toggle').on('click', function() {
        $('.filters-sidebar').toggleClass('active');
    });

    // Initialize on page load
    $(document).ready(function() {
        // Trigger scroll event once to set initial state
        $(window).trigger('scroll');
        
        // Add loading complete class
        $('body').addClass('loaded');
    });

})(jQuery);
