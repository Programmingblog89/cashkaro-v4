// $(document).ready(function() {
//     const scrollContainer = $('.scroll-container');
//     const scrollContent = $('.scroll-content');
//     const scrollLeft = $('.scroll-left');
//     const scrollRight = $('.scroll-right');
    
//     // Dynamic scroll amount based on screen size
//     function getScrollAmount() {
//         if (window.innerWidth <= 400) {
//             return 240; // 220px item + 20px gap
//         } else if (window.innerWidth <= 576) {
//             return 270; // 250px item + 20px gap
//         } else if (window.innerWidth <= 768) {
//             return 300; // 280px item + 20px gap
//         } else {
//             return 370; // 350px item + 20px gap
//         }
//     }
    
//     // Scroll right
//     scrollRight.on('click', function() {
//         scrollContainer.animate({
//             scrollLeft: '+=' + getScrollAmount()
//         }, 500, 'swing');
//     });
    
//     // Scroll left
//     scrollLeft.on('click', function() {
//         scrollContainer.animate({
//             scrollLeft: '-=' + getScrollAmount()
//         }, 500, 'swing');
//     });
    
//     // Auto-hide buttons based on scroll position
//     function updateButtons() {
//         const scrollPos = scrollContainer.scrollLeft();
//         const maxScroll = scrollContent[0].scrollWidth - scrollContainer.width();
        
//         if (scrollPos <= 0) {
//             scrollLeft.fadeOut(200);
//         } else {
//             scrollLeft.fadeIn(200);
//         }
        
//         if (scrollPos >= maxScroll - 5) {
//             scrollRight.fadeOut(200);
//         } else {
//             scrollRight.fadeIn(200);
//         }
//     }
    
//     updateButtons();
    
//     scrollContainer.on('scroll', function() {
//         updateButtons();
//     });
    
//     // Mouse drag to scroll
//     let isDown = false;
//     let startX;
//     let scrollLeftPos;
    
//     scrollContainer.on('mousedown', function(e) {
//         isDown = true;
//         startX = e.pageX - scrollContainer.offset().left;
//         scrollLeftPos = scrollContainer.scrollLeft();
//     });
    
//     scrollContainer.on('mouseleave mouseup', function() {
//         isDown = false;
//     });
    
//     scrollContainer.on('mousemove', function(e) {
//         if (!isDown) return;
//         e.preventDefault();
//         const x = e.pageX - scrollContainer.offset().left;
//         const walk = (x - startX) * 2;
//         scrollContainer.scrollLeft(scrollLeftPos - walk);
//     });
    
//     // Touch support for mobile
//     let touchStartX = 0;
//     let touchScrollLeft = 0;
    
//     scrollContainer.on('touchstart', function(e) {
//         touchStartX = e.touches[0].pageX;
//         touchScrollLeft = scrollContainer.scrollLeft();
//     });
    
//     scrollContainer.on('touchmove', function(e) {
//         const touchX = e.touches[0].pageX;
//         const diff = touchStartX - touchX;
//         scrollContainer.scrollLeft(touchScrollLeft + diff);
//     });
// });


$(document).ready(function() {
    const scrollContainer = $('.scroll-container');
    const scrollContent = $('.scroll-content');
    const scrollLeft = $('.scroll-left');
    const scrollRight = $('.scroll-right');
    let autoScrollInterval;
    let isUserInteracting = false;
    
    // Dynamic scroll amount based on screen size
    function getScrollAmount() {
        if (window.innerWidth <= 400) {
            return 240; // 220px item + 20px gap
        } else if (window.innerWidth <= 576) {
            return 270; // 250px item + 20px gap
        } else if (window.innerWidth <= 768) {
            return 300; // 280px item + 20px gap
        } else {
            return 370; // 350px item + 20px gap
        }
    }
    
    // Auto-hide buttons based on scroll position
    function updateButtons() {
        const scrollPos = scrollContainer.scrollLeft();
        const maxScroll = scrollContent[0].scrollWidth - scrollContainer.width();
        
        if (scrollPos <= 0) {
            scrollLeft.fadeOut(200);
        } else {
            scrollLeft.fadeIn(200);
        }
        
        if (scrollPos >= maxScroll - 5) {
            scrollRight.fadeOut(200);
        } else {
            scrollRight.fadeIn(200);
        }
    }
    
    // Auto scroll function
    function autoScroll() {
        const scrollPos = scrollContainer.scrollLeft();
        const maxScroll = scrollContent[0].scrollWidth - scrollContainer.width();
        
        // If reached end, scroll back to start
        if (scrollPos >= maxScroll - 5) {
            scrollContainer.animate({
                scrollLeft: 0
            }, 800, 'swing');
        } else {
            // Scroll to next item
            scrollContainer.animate({
                scrollLeft: '+=' + getScrollAmount()
            }, 800, 'swing');
        }
    }
    
    // Start auto scroll
    function startAutoScroll() {
        stopAutoScroll(); // Clear any existing interval
        autoScrollInterval = setInterval(function() {
            if (!isUserInteracting) {
                autoScroll();
            }
        }, 5000); // 5 seconds
    }
    
    // Stop auto scroll
    function stopAutoScroll() {
        if (autoScrollInterval) {
            clearInterval(autoScrollInterval);
        }
    }
    
    // Scroll right button
    scrollRight.on('click', function() {
        isUserInteracting = true;
        scrollContainer.animate({
            scrollLeft: '+=' + getScrollAmount()
        }, 500, 'swing');
        
        // Resume auto scroll after 10 seconds
        setTimeout(function() {
            isUserInteracting = false;
        }, 10000);
    });
    
    // Scroll left button
    scrollLeft.on('click', function() {
        isUserInteracting = true;
        scrollContainer.animate({
            scrollLeft: '-=' + getScrollAmount()
        }, 500, 'swing');
        
        // Resume auto scroll after 10 seconds
        setTimeout(function() {
            isUserInteracting = false;
        }, 10000);
    });
    
    // Initial button state
    updateButtons();
    
    // Update buttons on scroll
    scrollContainer.on('scroll', function() {
        updateButtons();
    });
    
    // Mouse drag to scroll
    let isDown = false;
    let startX;
    let scrollLeftPos;
    
    scrollContainer.on('mousedown', function(e) {
        isDown = true;
        isUserInteracting = true;
        startX = e.pageX - scrollContainer.offset().left;
        scrollLeftPos = scrollContainer.scrollLeft();
    });
    
    scrollContainer.on('mouseleave mouseup', function() {
        isDown = false;
        // Resume auto scroll after 10 seconds
        setTimeout(function() {
            isUserInteracting = false;
        }, 10000);
    });
    
    scrollContainer.on('mousemove', function(e) {
        if (!isDown) return;
        e.preventDefault();
        const x = e.pageX - scrollContainer.offset().left;
        const walk = (x - startX) * 2;
        scrollContainer.scrollLeft(scrollLeftPos - walk);
    });
    
    // Touch support for mobile
    let touchStartX = 0;
    let touchScrollLeft = 0;
    
    scrollContainer.on('touchstart', function(e) {
        isUserInteracting = true;
        touchStartX = e.touches[0].pageX;
        touchScrollLeft = scrollContainer.scrollLeft();
    });
    
    scrollContainer.on('touchmove', function(e) {
        const touchX = e.touches[0].pageX;
        const diff = touchStartX - touchX;
        scrollContainer.scrollLeft(touchScrollLeft + diff);
    });
    
    scrollContainer.on('touchend', function() {
        // Resume auto scroll after 10 seconds
        setTimeout(function() {
            isUserInteracting = false;
        }, 10000);
    });
    
    // Pause auto scroll on hover
    scrollContainer.on('mouseenter', function() {
        isUserInteracting = true;
    });
    
    scrollContainer.on('mouseleave', function() {
        setTimeout(function() {
            isUserInteracting = false;
        }, 2000);
    });
    
    // Start auto scroll on page load
    startAutoScroll();
    
    // Stop auto scroll when page is hidden
    $(document).on('visibilitychange', function() {
        if (document.hidden) {
            stopAutoScroll();
        } else {
            startAutoScroll();
        }
    });


    ///////////////////
     // Flash Deals Scroll
    const scrollContainerFlashdeals = $('.scroll-container-flashdeals');
    const scrollContentFlashdeals = $('.scroll-content-flashdeals');
    const scrollLeftFlashdeals = $('.scroll-left-flashdeals');
    const scrollRightFlashdeals = $('.scroll-right-flashdeals');
    let autoScrollIntervalFlashdeals;
    let isUserInteractingFlashdeals = false;
    
    // Dynamic scroll amount based on screen size
    function getScrollAmountFlashdeals() {
        if (window.innerWidth <= 400) {
            return 240; // 220px item + 20px gap
        } else if (window.innerWidth <= 576) {
            return 270; // 250px item + 20px gap
        } else if (window.innerWidth <= 768) {
            return 300; // 280px item + 20px gap
        } else {
            return 370; // 350px item + 20px gap
        }
    }
    
    // Auto-hide buttons based on scroll position
    function updateButtonsFlashdeals() {
        const scrollPos = scrollContainerFlashdeals.scrollLeft();
        const maxScroll = scrollContentFlashdeals[0].scrollWidth - scrollContainerFlashdeals.width();
        
        if (scrollPos <= 0) {
            scrollLeftFlashdeals.fadeOut(200);
        } else {
            scrollLeftFlashdeals.fadeIn(200);
        }
        
        if (scrollPos >= maxScroll - 5) {
            scrollRightFlashdeals.fadeOut(200);
        } else {
            scrollRightFlashdeals.fadeIn(200);
        }
    }
    
    // Auto scroll function
    function autoScrollFlashdeals() {
        const scrollPos = scrollContainerFlashdeals.scrollLeft();
        const maxScroll = scrollContentFlashdeals[0].scrollWidth - scrollContainerFlashdeals.width();
        
        // If reached end, scroll back to start
        if (scrollPos >= maxScroll - 5) {
            scrollContainerFlashdeals.animate({
                scrollLeft: 0
            }, 800, 'swing');
        } else {
            // Scroll to next item
            scrollContainerFlashdeals.animate({
                scrollLeft: '+=' + getScrollAmountFlashdeals()
            }, 800, 'swing');
        }
    }
    
    // Start auto scroll
    function startAutoScrollFlashdeals() {
        stopAutoScrollFlashdeals(); // Clear any existing interval
        autoScrollIntervalFlashdeals = setInterval(function() {
            if (!isUserInteractingFlashdeals) {
                autoScrollFlashdeals();
            }
        }, 5000); // 5 seconds
    }
    
    // Stop auto scroll
    function stopAutoScrollFlashdeals() {
        if (autoScrollIntervalFlashdeals) {
            clearInterval(autoScrollIntervalFlashdeals);
        }
    }
    
    // Scroll right button
    scrollRightFlashdeals.on('click', function() {
        isUserInteractingFlashdeals = true;
        scrollContainerFlashdeals.animate({
            scrollLeft: '+=' + getScrollAmountFlashdeals()
        }, 500, 'swing');
        
        // Resume auto scroll after 10 seconds
        setTimeout(function() {
            isUserInteractingFlashdeals = false;
        }, 10000);
    });
    
    // Scroll left button
    scrollLeftFlashdeals.on('click', function() {
        isUserInteractingFlashdeals = true;
        scrollContainerFlashdeals.animate({
            scrollLeft: '-=' + getScrollAmountFlashdeals()
        }, 500, 'swing');
        
        // Resume auto scroll after 10 seconds
        setTimeout(function() {
            isUserInteractingFlashdeals = false;
        }, 10000);
    });
    
    // Initial button state
    updateButtonsFlashdeals();
    
    // Update buttons on scroll
    scrollContainerFlashdeals.on('scroll', function() {
        updateButtonsFlashdeals();
    });
    
    // Mouse drag to scroll
    let isDownFlashdeals = false;
    let startXFlashdeals;
    let scrollLeftPosFlashdeals;
    
    scrollContainerFlashdeals.on('mousedown', function(e) {
        isDownFlashdeals = true;
        isUserInteractingFlashdeals = true;
        startXFlashdeals = e.pageX - scrollContainerFlashdeals.offset().left;
        scrollLeftPosFlashdeals = scrollContainerFlashdeals.scrollLeft();
    });
    
    scrollContainerFlashdeals.on('mouseleave mouseup', function() {
        isDownFlashdeals = false;
        // Resume auto scroll after 10 seconds
        setTimeout(function() {
            isUserInteractingFlashdeals = false;
        }, 10000);
    });
    
    scrollContainerFlashdeals.on('mousemove', function(e) {
        if (!isDownFlashdeals) return;
        e.preventDefault();
        const x = e.pageX - scrollContainerFlashdeals.offset().left;
        const walk = (x - startXFlashdeals) * 2;
        scrollContainerFlashdeals.scrollLeft(scrollLeftPosFlashdeals - walk);
    });
    
    // Touch support for mobile
    let touchStartXFlashdeals = 0;
    let touchScrollLeftFlashdeals = 0;
    
    scrollContainerFlashdeals.on('touchstart', function(e) {
        isUserInteractingFlashdeals = true;
        touchStartXFlashdeals = e.touches[0].pageX;
        touchScrollLeftFlashdeals = scrollContainerFlashdeals.scrollLeft();
    });
    
    scrollContainerFlashdeals.on('touchmove', function(e) {
        const touchX = e.touches[0].pageX;
        const diff = touchStartXFlashdeals - touchX;
        scrollContainerFlashdeals.scrollLeft(touchScrollLeftFlashdeals + diff);
    });
    
    scrollContainerFlashdeals.on('touchend', function() {
        // Resume auto scroll after 10 seconds
        setTimeout(function() {
            isUserInteractingFlashdeals = false;
        }, 10000);
    });
    
    // Pause auto scroll on hover
    scrollContainerFlashdeals.on('mouseenter', function() {
        isUserInteractingFlashdeals = true;
    });
    
    scrollContainerFlashdeals.on('mouseleave', function() {
        setTimeout(function() {
            isUserInteractingFlashdeals = false;
        }, 2000);
    });
    
    // Start auto scroll on page load (only if elements exist)
    if (scrollContainerFlashdeals.length > 0) {
        startAutoScrollFlashdeals();
    }
    
    // Stop auto scroll when page is hidden
    $(document).on('visibilitychange', function() {
        if (document.hidden) {
            stopAutoScrollFlashdeals();
        } else {
            if (scrollContainerFlashdeals.length > 0) {
                startAutoScrollFlashdeals();
            }
        }
    });
    


    //////
    const categoryScrollContainer = $('.category-scroll-container');
    const categoryScrollContent = $('.category-scroll-content');
    const categoryScrollLeft = $('.category-scroll-left');
    const categoryScrollRight = $('.category-scroll-right');
    let categoryAutoScrollInterval;
    let isCategoryUserInteracting = false;
    
    // Dynamic scroll amount based on screen size
    function getCategoryScrollAmount() {
        if (window.innerWidth <= 400) {
            return 130; // 110px item + 20px gap
        } else if (window.innerWidth <= 576) {
            return 150; // 130px item + 20px gap
        } else if (window.innerWidth <= 768) {
            return 170; // 150px item + 20px gap
        } else {
            return 200; // 180px item + 20px gap
        }
    }
    
    // Auto-hide buttons based on scroll position
    function updateCategoryButtons() {
        const scrollPos = categoryScrollContainer.scrollLeft();
        const maxScroll = categoryScrollContent[0].scrollWidth - categoryScrollContainer.width();
        
        if (scrollPos <= 0) {
            categoryScrollLeft.fadeOut(200);
        } else {
            categoryScrollLeft.fadeIn(200);
        }
        
        if (scrollPos >= maxScroll - 5) {
            categoryScrollRight.fadeOut(200);
        } else {
            categoryScrollRight.fadeIn(200);
        }
    }
    
    // Auto scroll function
    function categoryAutoScroll() {
        const scrollPos = categoryScrollContainer.scrollLeft();
        const maxScroll = categoryScrollContent[0].scrollWidth - categoryScrollContainer.width();
        
        if (scrollPos >= maxScroll - 5) {
            categoryScrollContainer.animate({
                scrollLeft: 0
            }, 800, 'swing');
        } else {
            categoryScrollContainer.animate({
                scrollLeft: '+=' + getCategoryScrollAmount()
            }, 800, 'swing');
        }
    }
    
    // Start auto scroll
    function startCategoryAutoScroll() {
        stopCategoryAutoScroll();
        categoryAutoScrollInterval = setInterval(function() {
            if (!isCategoryUserInteracting) {
                categoryAutoScroll();
            }
        }, 5000); // 5 seconds
    }
    
    // Stop auto scroll
    function stopCategoryAutoScroll() {
        if (categoryAutoScrollInterval) {
            clearInterval(categoryAutoScrollInterval);
        }
    }
    
    // Scroll right button
    categoryScrollRight.on('click', function() {
        isCategoryUserInteracting = true;
        categoryScrollContainer.animate({
            scrollLeft: '+=' + getCategoryScrollAmount()
        }, 500, 'swing');
        
        setTimeout(function() {
            isCategoryUserInteracting = false;
        }, 10000);
    });
    
    // Scroll left button
    categoryScrollLeft.on('click', function() {
        isCategoryUserInteracting = true;
        categoryScrollContainer.animate({
            scrollLeft: '-=' + getCategoryScrollAmount()
        }, 500, 'swing');
        
        setTimeout(function() {
            isCategoryUserInteracting = false;
        }, 10000);
    });
    
    // Initial button state
    updateCategoryButtons();
    
    // Update buttons on scroll
    categoryScrollContainer.on('scroll', function() {
        updateCategoryButtons();
    });
    
    // Mouse drag to scroll
    let isCategoryDown = false;
    let categoryStartX;
    let categoryScrollLeftPos;
    
    categoryScrollContainer.on('mousedown', function(e) {
        isCategoryDown = true;
        isCategoryUserInteracting = true;
        categoryStartX = e.pageX - categoryScrollContainer.offset().left;
        categoryScrollLeftPos = categoryScrollContainer.scrollLeft();
    });
    
    categoryScrollContainer.on('mouseleave mouseup', function() {
        isCategoryDown = false;
        setTimeout(function() {
            isCategoryUserInteracting = false;
        }, 10000);
    });
    
    categoryScrollContainer.on('mousemove', function(e) {
        if (!isCategoryDown) return;
        e.preventDefault();
        const x = e.pageX - categoryScrollContainer.offset().left;
        const walk = (x - categoryStartX) * 2;
        categoryScrollContainer.scrollLeft(categoryScrollLeftPos - walk);
    });
    
    // Touch support for mobile
    let categoryTouchStartX = 0;
    let categoryTouchScrollLeft = 0;
    
    categoryScrollContainer.on('touchstart', function(e) {
        isCategoryUserInteracting = true;
        categoryTouchStartX = e.touches[0].pageX;
        categoryTouchScrollLeft = categoryScrollContainer.scrollLeft();
    });
    
    categoryScrollContainer.on('touchmove', function(e) {
        const touchX = e.touches[0].pageX;
        const diff = categoryTouchStartX - touchX;
        categoryScrollContainer.scrollLeft(categoryTouchScrollLeft + diff);
    });
    
    categoryScrollContainer.on('touchend', function() {
        setTimeout(function() {
            isCategoryUserInteracting = false;
        }, 10000);
    });
    
    // Pause auto scroll on hover
    categoryScrollContainer.on('mouseenter', function() {
        isCategoryUserInteracting = true;
    });
    
    categoryScrollContainer.on('mouseleave', function() {
        setTimeout(function() {
            isCategoryUserInteracting = false;
        }, 2000);
    });
    
    // Start auto scroll on page load
    startCategoryAutoScroll();
    
    // Stop auto scroll when page is hidden
    $(document).on('visibilitychange', function() {
        if (document.hidden) {
            stopCategoryAutoScroll();
        } else {
            startCategoryAutoScroll();
        }
    });
});