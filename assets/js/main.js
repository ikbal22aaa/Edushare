/**
 * EduShare - Main JavaScript File
 * Beautiful & Modern Interactions
 */

$(document).ready(function() {
    
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    // Initialize popovers
    var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });
    
    // Smooth scroll with easing
    $('a[href^="#"]').on('click', function(event) {
        var target = $(this.getAttribute('href'));
        if(target.length) {
            event.preventDefault();
            $('html, body').stop().animate({
                scrollTop: target.offset().top - 70
            }, 1000, 'swing');
        }
    });
    
    // Navbar scroll effect
    $(window).scroll(function() {
        if ($(this).scrollTop() > 50) {
            $('.navbar').addClass('navbar-scrolled shadow-lg');
        } else {
            $('.navbar').removeClass('navbar-scrolled shadow-lg');
        }
    });
    
    // Animations disabled for home page - uncomment below to enable
    /*
    // Animate elements on scroll (Intersection Observer)
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('fade-in');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);
    
    // Observe cards and sections
    document.querySelectorAll('.card, .stat-card, section').forEach(el => {
        observer.observe(el);
    });
    
    // Add parallax effect to hero section
    $(window).scroll(function() {
        var scrolled = $(window).scrollTop();
        $('.hero-section').css('transform', 'translateY(' + (scrolled * 0.5) + 'px)');
    });
    */
    
    // Auto-hide alerts
    $('.alert').delay(5000).slideUp(300);
    
    // Confirm delete actions
    $('.confirm-delete').on('click', function(e) {
        if (!confirm('Êtes-vous sûr de vouloir supprimer cet élément ?')) {
            e.preventDefault();
        }
    });
    
    // Character counter for textareas
    $('textarea[maxlength]').each(function() {
        var maxLength = $(this).attr('maxlength');
        var currentLength = $(this).val().length;
        var counter = $('<small class="text-muted float-end">' + currentLength + '/' + maxLength + '</small>');
        $(this).after(counter);
        
        $(this).on('input', function() {
            var length = $(this).val().length;
            counter.text(length + '/' + maxLength);
        });
    });
    
    // Preview image before upload
    $('input[type="file"][accept="image/*"]').on('change', function() {
        var input = this;
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                var preview = $(input).siblings('.image-preview');
                if (preview.length) {
                    preview.attr('src', e.target.result).show();
                } else {
                    $(input).after('<img class="image-preview mt-2" src="' + e.target.result + '" style="max-width: 200px;">');
                }
            };
            reader.readAsDataURL(input.files[0]);
        }
    });
    
    // Star rating system
    $('.rating-stars i').on('click', function() {
        var rating = $(this).data('rating');
        var container = $(this).closest('.rating-stars');
        
        container.find('i').removeClass('fas').addClass('far');
        container.find('i').each(function() {
            if ($(this).data('rating') <= rating) {
                $(this).removeClass('far').addClass('fas');
            }
        });
        
        // Update hidden input if exists
        container.siblings('input[type="hidden"]').val(rating);
    });
    
    // Toggle favorite
    $('.btn-favorite').on('click', function(e) {
        e.preventDefault();
        var btn = $(this);
        var resourceId = btn.data('resource-id');
        
        $.ajax({
            url: 'ajax/toggle-favorite.php',
            method: 'POST',
            data: { resource_id: resourceId },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    btn.find('i').toggleClass('far fas');
                    btn.toggleClass('text-muted text-danger');
                }
            }
        });
    });
    
    // Load more resources (infinite scroll)
    var loading = false;
    var page = 2;
    
    $(window).scroll(function() {
        if ($(window).scrollTop() + $(window).height() > $(document).height() - 100) {
            if (!loading && $('.load-more-trigger').length) {
                loading = true;
                $('.loading-spinner').show();
                
                $.ajax({
                    url: 'ajax/load-resources.php',
                    method: 'GET',
                    data: { page: page },
                    success: function(html) {
                        if (html.trim()) {
                            $('.resources-container').append(html);
                            page++;
                            loading = false;
                            $('.loading-spinner').hide();
                        } else {
                            $('.load-more-trigger').remove();
                            $('.loading-spinner').hide();
                        }
                    }
                });
            }
        }
    });
    
    // Filter resources
    $('#filterForm input, #filterForm select').on('change', function() {
        $('#filterForm').submit();
    });
    
    // Clear filters
    $('.clear-filters').on('click', function() {
        $('#filterForm')[0].reset();
        $('#filterForm').submit();
    });
    
    // Copy link to clipboard
    $('.copy-link').on('click', function(e) {
        e.preventDefault();
        var link = $(this).data('link');
        
        var temp = $('<input>');
        $('body').append(temp);
        temp.val(link).select();
        document.execCommand('copy');
        temp.remove();
        
        // Show feedback
        var btn = $(this);
        var originalText = btn.html();
        btn.html('<i class="fas fa-check me-1"></i>Copié !');
        setTimeout(function() {
            btn.html(originalText);
        }, 2000);
    });
    
    // File upload progress
    $('form[enctype="multipart/form-data"]').on('submit', function() {
        if ($(this).find('input[type="file"]').val()) {
            var progressBar = '<div class="progress mt-3"><div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 100%">Téléchargement en cours...</div></div>';
            $(this).find('[type="submit"]').prop('disabled', true).after(progressBar);
        }
    });
    
    // Advanced Search Suggestions
    var searchTimeout;
    $('#searchInput').on('keyup', function() {
        clearTimeout(searchTimeout);
        var query = $(this).val();
        
        if (query.length >= 2) {
            searchTimeout = setTimeout(function() {
                $.ajax({
                    url: 'ajax/search-suggestions.php',
                    method: 'GET',
                    data: { q: query },
                    dataType: 'json',
                    success: function(data) {
                        var suggestions = $('#searchSuggestions');
                        suggestions.empty();
                        
                        var hasResults = false;
                        
                        // Ressources
                        if (data.ressources && data.ressources.length > 0) {
                            hasResults = true;
                            suggestions.append('<div class="suggestion-category"><small class="text-muted fw-bold"><i class="fas fa-book me-2"></i>Ressources</small></div>');
                            data.ressources.forEach(function(item) {
                                var stars = getStarRating(item.note_moyenne);
                                suggestions.append(
                                    '<a href="ressource-detail.php?id=' + item.id + '" class="list-group-item list-group-item-action">' +
                                    '<div class="d-flex justify-content-between align-items-start">' +
                                    '<div class="flex-grow-1">' +
                                    '<div class="fw-bold">' + item.titre + '</div>' +
                                    '<small class="text-muted">' + item.matiere_nom + ' • ' + item.type_ressource + '</small>' +
                                    '</div>' +
                                    '<div class="text-end">' +
                                    '<small class="text-warning">' + stars + ' ' + item.note_moyenne + '</small>' +
                                    '</div>' +
                                    '</div>' +
                                    '</a>'
                                );
                            });
                        }
                        
                        // Utilisateurs
                        if (data.users && data.users.length > 0) {
                            hasResults = true;
                            suggestions.append('<div class="suggestion-category mt-2"><small class="text-muted fw-bold"><i class="fas fa-user me-2"></i>Enseignants</small></div>');
                            data.users.forEach(function(user) {
                                suggestions.append(
                                    '<a href="profil.php?id=' + user.id + '" class="list-group-item list-group-item-action">' +
                                    '<div class="d-flex align-items-center">' +
                                    '<img src="uploads/avatars/' + user.avatar + '" class="rounded-circle me-2" width="32" height="32" onerror="this.src=\'uploads/avatars/default-avatar.png\'">' +
                                    '<div>' +
                                    '<div class="fw-bold">' + user.prenom + ' ' + user.nom + '</div>' +
                                    '<small class="text-muted">' + user.role + '</small>' +
                                    '</div>' +
                                    '</div>' +
                                    '</a>'
                                );
                            });
                        }
                        
                        // Catégories
                        if (data.categories && data.categories.length > 0) {
                            hasResults = true;
                            suggestions.append('<div class="suggestion-category mt-2"><small class="text-muted fw-bold"><i class="fas fa-folder me-2"></i>Catégories</small></div>');
                            data.categories.forEach(function(cat) {
                                suggestions.append(
                                    '<a href="ressources.php?categorie=' + cat.id + '" class="list-group-item list-group-item-action">' +
                                    '<div class="fw-bold">' + cat.nom + '</div>' +
                                    '<small class="text-muted">' + cat.description + '</small>' +
                                    '</a>'
                                );
                            });
                        }
                        
                        if (hasResults) {
                            suggestions.show();
                        } else {
                            suggestions.html('<div class="list-group-item text-center text-muted"><i class="fas fa-search me-2"></i>Aucun résultat trouvé</div>');
                            suggestions.show();
                        }
                    }
                });
            }, 300);
        } else {
            $('#searchSuggestions').hide();
        }
    });
    
    // Hide suggestions when clicking outside
    $(document).on('click', function(e) {
        if (!$(e.target).closest('.search-bar').length) {
            $('#searchSuggestions').hide();
        }
    });
    
    // Form validation
    $('form.needs-validation').on('submit', function(e) {
        if (!this.checkValidity()) {
            e.preventDefault();
            e.stopPropagation();
        }
        $(this).addClass('was-validated');
    });
    
    // Print page
    $('.btn-print').on('click', function() {
        window.print();
    });
    
    // Back to top button
    $(window).scroll(function() {
        if ($(this).scrollTop() > 100) {
            $('.back-to-top').fadeIn();
        } else {
            $('.back-to-top').fadeOut();
        }
    });
    
    $('.back-to-top').on('click', function(e) {
        e.preventDefault();
        $('html, body').animate({scrollTop: 0}, 500);
    });
});

// Utility Functions

function showNotification(message, type = 'success') {
    var alertClass = 'alert-' + type;
    var alert = '<div class="alert ' + alertClass + ' alert-dismissible fade show position-fixed top-0 end-0 m-3" role="alert" style="z-index: 9999;">' +
                message +
                '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>' +
                '</div>';
    
    $('body').append(alert);
    
    setTimeout(function() {
        $('.alert').fadeOut(300, function() {
            $(this).remove();
        });
    }, 3000);
}

function formatFileSize(bytes) {
    if (bytes >= 1073741824) {
        return (bytes / 1073741824).toFixed(2) + ' GB';
    } else if (bytes >= 1048576) {
        return (bytes / 1048576).toFixed(2) + ' MB';
    } else if (bytes >= 1024) {
        return (bytes / 1024).toFixed(2) + ' KB';
    } else {
        return bytes + ' octets';
    }
}

function timeAgo(date) {
    var seconds = Math.floor((new Date() - new Date(date)) / 1000);
    var interval = Math.floor(seconds / 31536000);
    
    if (interval > 1) return interval + " ans";
    interval = Math.floor(seconds / 2592000);
    if (interval > 1) return interval + " mois";
    interval = Math.floor(seconds / 86400);
    if (interval > 1) return interval + " jours";
    interval = Math.floor(seconds / 3600);
    if (interval > 1) return interval + " heures";
    interval = Math.floor(seconds / 60);
    if (interval > 1) return interval + " minutes";
    return Math.floor(seconds) + " secondes";
}

function getStarRating(rating) {
    var stars = '';
    var fullStars = Math.floor(rating);
    var hasHalfStar = (rating % 1) >= 0.5;
    
    for (var i = 0; i < fullStars; i++) {
        stars += '<i class="fas fa-star"></i>';
    }
    if (hasHalfStar) {
        stars += '<i class="fas fa-star-half-alt"></i>';
    }
    var emptyStars = 5 - fullStars - (hasHalfStar ? 1 : 0);
    for (var i = 0; i < emptyStars; i++) {
        stars += '<i class="far fa-star"></i>';
    }
    
    return stars;
}

// Real-time Notifications System
function loadNotifications() {
    $.ajax({
        url: 'ajax/get-notifications.php',
        method: 'GET',
        dataType: 'json',
        success: function(data) {
            if (data.success) {
                // Update notification count badge
                var badge = $('#notificationBadge');
                if (data.unread_count > 0) {
                    badge.text(data.unread_count).show();
                } else {
                    badge.hide();
                }
                
                // Update notifications dropdown
                var dropdown = $('#notificationDropdown');
                dropdown.empty();
                
                if (data.notifications.length > 0) {
                    data.notifications.forEach(function(notif) {
                        var readClass = notif.lu == 0 ? 'bg-light' : '';
                        var icon = getNotificationIcon(notif.type_notification);
                        
                        dropdown.append(
                            '<a href="' + (notif.lien || '#') + '" class="dropdown-item ' + readClass + ' notification-item" data-id="' + notif.id + '">' +
                            '<div class="d-flex align-items-start">' +
                            '<div class="me-3">' + icon + '</div>' +
                            '<div class="flex-grow-1">' +
                            '<div class="fw-bold small">' + notif.titre + '</div>' +
                            '<div class="text-muted small">' + notif.message + '</div>' +
                            '<div class="text-muted tiny">' + timeAgo(notif.date_creation) + '</div>' +
                            '</div>' +
                            '</div>' +
                            '</a>'
                        );
                    });
                    
                    dropdown.append('<div class="dropdown-divider"></div>');
                    dropdown.append('<a href="notifications.php" class="dropdown-item text-center text-primary small"><i class="fas fa-eye me-2"></i>Voir toutes les notifications</a>');
                } else {
                    dropdown.append('<div class="dropdown-item text-center text-muted"><i class="fas fa-bell-slash me-2"></i>Aucune notification</div>');
                }
            }
        }
    });
}

function getNotificationIcon(type) {
    var icons = {
        'nouveau_commentaire': '<i class="fas fa-comment text-primary"></i>',
        'nouvelle_evaluation': '<i class="fas fa-star text-warning"></i>',
        'ressource_approuvee': '<i class="fas fa-check-circle text-success"></i>',
        'ressource_rejetee': '<i class="fas fa-times-circle text-danger"></i>',
        'nouveau_telechargement': '<i class="fas fa-download text-info"></i>',
        'mention': '<i class="fas fa-at text-purple"></i>',
        'message': '<i class="fas fa-envelope text-primary"></i>',
        'badge': '<i class="fas fa-award text-warning"></i>'
    };
    
    return icons[type] || '<i class="fas fa-bell text-secondary"></i>';
}

// Mark notification as read when clicked
$(document).on('click', '.notification-item', function() {
    var notifId = $(this).data('id');
    $.ajax({
        url: 'ajax/mark-notification-read.php',
        method: 'POST',
        data: { notification_id: notifId },
        dataType: 'json'
    });
});

// Load notifications on page load and refresh every 30 seconds
if ($('#notificationBadge').length > 0) {
    loadNotifications();
    setInterval(loadNotifications, 30000);
}

// Dark Mode Toggle
$(document).ready(function() {
    const darkModeToggle = $('#darkModeToggle');
    const darkModeIcon = $('#darkModeIcon');
    const htmlElement = $('html');
    
    // Check for saved theme preference or default to 'light'
    const currentTheme = localStorage.getItem('theme') || 'light';
    htmlElement.attr('data-theme', currentTheme);
    
    // Update icon based on current theme
    if (currentTheme === 'dark') {
        darkModeIcon.removeClass('fa-moon').addClass('fa-sun');
    }
    
    // Toggle dark mode
    darkModeToggle.on('click', function(e) {
        e.preventDefault();
        
        const currentTheme = htmlElement.attr('data-theme');
        const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
        
        htmlElement.attr('data-theme', newTheme);
        localStorage.setItem('theme', newTheme);
        
        // Update icon with animation
        darkModeIcon.fadeOut(200, function() {
            if (newTheme === 'dark') {
                $(this).removeClass('fa-moon').addClass('fa-sun');
            } else {
                $(this).removeClass('fa-sun').addClass('fa-moon');
            }
            $(this).fadeIn(200);
        });
        
        // Show notification
        showNotification(
            newTheme === 'dark' ? 
            '<i class="fas fa-moon me-2"></i>Mode sombre activé' : 
            '<i class="fas fa-sun me-2"></i>Mode clair activé',
            'info'
        );
    });
});

// Social Share System
function shareResource(resourceId, platform, title, url) {
    // Track share
    $.ajax({
        url: 'ajax/share-stats.php',
        method: 'POST',
        data: {
            ressource_id: resourceId,
            platform: platform
        },
        dataType: 'json'
    });
    
    // Open share window
    const shareUrls = {
        facebook: `https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(url)}`,
        twitter: `https://twitter.com/intent/tweet?text=${encodeURIComponent(title)}&url=${encodeURIComponent(url)}`,
        linkedin: `https://www.linkedin.com/sharing/share-offsite/?url=${encodeURIComponent(url)}`,
        whatsapp: `https://wa.me/?text=${encodeURIComponent(title + ' ' + url)}`,
        telegram: `https://t.me/share/url?url=${encodeURIComponent(url)}&text=${encodeURIComponent(title)}`,
        email: `mailto:?subject=${encodeURIComponent(title)}&body=${encodeURIComponent(url)}`
    };
    
    if (shareUrls[platform]) {
        window.open(shareUrls[platform], '_blank', 'width=600,height=400');
        showNotification('<i class="fas fa-share-alt me-2"></i>Partage sur ' + platform.charAt(0).toUpperCase() + platform.slice(1), 'success');
    }
}

// Copy Link to Clipboard
function copyResourceLink(url, title) {
    if (navigator.clipboard) {
        navigator.clipboard.writeText(url).then(function() {
            showNotification('<i class="fas fa-check me-2"></i>Lien copié !', 'success');
        });
    } else {
        // Fallback
        const temp = $('<input>');
        $('body').append(temp);
        temp.val(url).select();
        document.execCommand('copy');
        temp.remove();
        showNotification('<i class="fas fa-check me-2"></i>Lien copié !', 'success');
    }
}

