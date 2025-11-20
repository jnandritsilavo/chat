<div class="chat-container">
    <!-- Panel des conversations -->
    <div class="conversations-panel">
        <div class="conversations-header">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Messages</h5>
                <button class="new-message-btn" id="newMessageBtn" data-bs-toggle="modal" data-bs-target="#newMessageModal">
                    <i class="fas fa-edit"></i>
                </button>
            </div>
            <div class="conversations-tabs">
                <button class="tab-btn active" data-tab="all">Tous</button>
                <button class="tab-btn" data-tab="unread">Non lus</button>
                <button class="tab-btn" data-tab="archived">Archivés</button>
            </div>
        </div>
        
        <div class="search-box">
            <div class="search-input-wrapper">
                <i class="fas fa-search"></i>
                <input type="text" id="searchUsers" placeholder="Rechercher une conversation...">
            </div>
        </div>

        <div class="conversations-list" id="conversationsList">
            <?php if (!empty($conversations)): ?>
                <?php foreach ($conversations as $conv): ?>
                    <?php 
                    $hasUnread = $conv['unread_count'] > 0;
                    $isOnline = rand(0, 1); // Simuler le statut en ligne
                    ?>
                    <div class="conversation-item <?= $hasUnread ? 'unread' : '' ?>" data-contact-id="<?= htmlspecialchars($conv['contact_id']) ?>">
                        <div class="conversation-avatar">
                            <?php if (!empty($conv['profile_picture'])): ?>
                                <img src="<?= base_url($conv['profile_picture']) ?>" alt="<?= htmlspecialchars($conv['contact_name']) ?>">
                            <?php else: ?>
                                <?= strtoupper(substr($conv['contact_name'], 0, 1)) ?>
                            <?php endif; ?>
                            <?php if ($isOnline): ?>
                                <span class="online-indicator"></span>
                            <?php endif; ?>
                        </div>
                        <div class="conversation-info">
                            <div class="conversation-name">
                                <?= htmlspecialchars($conv['contact_name']) ?>
                            </div>
                            <div class="conversation-last-message">
                                <?php 
                                $lastMsg = $conv['last_message'];
                                echo htmlspecialchars(strlen($lastMsg) > 45 ? substr($lastMsg, 0, 45) . '...' : $lastMsg);
                                ?>
                            </div>
                        </div>
                        <div class="conversation-meta">
                            <div class="conversation-time"><?= time_elapsed_string($conv['last_message_time']) ?></div>
                            <?php if ($hasUnread): ?>
                                <span class="unread-badge"><?= $conv['unread_count'] ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-state" style="padding: 60px 20px;">
                    <div class="empty-state-icon">
                        <i class="fas fa-comments"></i>
                    </div>
                    <h4>Aucune conversation</h4>
                    <p>Commencez une nouvelle conversation en recherchant un utilisateur</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Panel de chat -->
    <div class="chat-panel">
        <div class="empty-state">
            <div class="empty-state-icon">
                <i class="fas fa-comment-dots"></i>
            </div>
            <h4>Sélectionnez une conversation</h4>
            <p>Choisissez une conversation dans la liste pour commencer à discuter</p>
        </div>
    </div>
</div>

<!-- Modal Nouveau Message -->
<div class="modal fade" id="newMessageModal" tabindex="-1" aria-labelledby="newMessageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="newMessageModalLabel">
                    <i class="fas fa-paper-plane me-2"></i>Nouveau message
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="searchNewContact" class="form-label">À :</label>
                    <div class="search-input-wrapper">
                        <i class="fas fa-search"></i>
                        <input type="text" class="form-control" id="searchNewContact" placeholder="Rechercher un utilisateur...">
                    </div>
                </div>
                
                <div id="searchResultsContainer" class="search-results-list">
                    <!-- Les résultats de recherche apparaîtront ici -->
                </div>
                
                <div id="selectedContactContainer" style="display: none;">
                    <div class="selected-contact-card">
                        <div class="d-flex align-items-center mb-3">
                            <div class="conversation-avatar me-2" style="width: 40px; height: 40px; font-size: 16px;" id="selectedContactAvatar"></div>
                            <div class="flex-grow-1">
                                <div class="fw-bold" id="selectedContactName"></div>
                                <div class="text-muted small" id="selectedContactEmail"></div>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-danger" id="removeSelectedContact">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                        
                        <div class="mb-3">
                            <label for="newMessageContent" class="form-label">Message :</label>
                            <textarea class="form-control" id="newMessageContent" rows="4" placeholder="Écrivez votre message..."></textarea>
                        </div>
                        
                        <button type="button" class="btn btn-primary w-100" id="sendNewMessageBtn">
                            <i class="fas fa-paper-plane me-2"></i>Envoyer
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<style>
    .new-message-btn {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        border: none;
        background: var(--gradient-primary);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: var(--shadow-md);
    }

    .new-message-btn:hover {
        transform: scale(1.1) rotate(15deg);
        box-shadow: var(--shadow-lg);
    }

    .modal-content {
        border-radius: 16px;
        border: none;
        box-shadow: var(--shadow-lg);
    }

    .modal-header {
        background: var(--gradient-primary);
        color: white;
        border-radius: 16px 16px 0 0;
        padding: 20px 24px;
    }

    .modal-header .btn-close {
        filter: brightness(0) invert(1);
    }

    .modal-body {
        padding: 24px;
    }

    .search-results-list {
        max-height: 300px;
        overflow-y: auto;
        margin-top: 12px;
    }

    .search-result-item {
        display: flex;
        align-items: center;
        padding: 12px;
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.2s ease;
        border: 2px solid transparent;
    }

    .search-result-item:hover {
        background: var(--hover-color);
        border-color: var(--primary-color);
    }

    .search-result-item .conversation-avatar {
        width: 48px;
        height: 48px;
        font-size: 20px;
        margin-right: 12px;
    }

    .selected-contact-card {
        background: var(--secondary-color);
        padding: 20px;
        border-radius: 12px;
    }

    .empty-search-state {
        text-align: center;
        padding: 40px 20px;
        color: var(--text-muted);
    }

    .empty-search-state i {
        font-size: 48px;
        margin-bottom: 12px;
        opacity: 0.5;
    }

    .search-input-wrapper {
        position: relative;
    }

    .search-input-wrapper i {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-muted);
    }

    .search-input-wrapper .form-control {
        padding-left: 38px;
        border-radius: 12px;
        border: 2px solid var(--border-color);
        transition: all 0.3s ease;
    }

    .search-input-wrapper .form-control:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
    }

    .modal-body textarea {
        border-radius: 12px;
        border: 2px solid var(--border-color);
        resize: none;
        transition: all 0.3s ease;
    }

    .modal-body textarea:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
    }
</style>

<script>
$(document).ready(function() {
    const BASE_URL = '<?= base_url() ?>';
    const USER_ID = '<?= $user_id ?>';
    let selectedContact = null;

    // Gérer les onglets
    $('.tab-btn').on('click', function() {
        $('.tab-btn').removeClass('active');
        $(this).addClass('active');
        const tab = $(this).data('tab');
        filterConversations(tab);
    });

    // Filtrer les conversations
    function filterConversations(tab) {
        const $items = $('.conversation-item');
        
        switch(tab) {
            case 'unread':
                $items.hide();
                $items.filter('.unread').show();
                break;
            case 'archived':
                $items.hide();
                // Implémenter la logique d'archivage si nécessaire
                break;
            default:
                $items.show();
        }
    }

    // Clic sur une conversation
    $(document).on('click', '.conversation-item', function() {
        const contactId = $(this).data('contact-id');
        
        // Animation de transition
        $(this).addClass('active').siblings().removeClass('active');
        
        // Redirection avec animation
        setTimeout(() => {
            window.location.href = BASE_URL + 'chat/conversation/' + contactId;
        }, 200);
    });

    // Recherche d'utilisateurs avec debounce
    let searchTimeout;
    $('#searchUsers').on('input', function() {
        clearTimeout(searchTimeout);
        const query = $(this).val().trim();

        if (query.length > 0) {
            searchTimeout = setTimeout(function() {
                searchUsers(query);
            }, 300);
        } else {
            loadConversations();
        }
    });

    // ==================== NOUVEAU MESSAGE ====================
    
    // Recherche dans le modal de nouveau message
    let newMessageSearchTimeout;
    $('#searchNewContact').on('input', function() {
        clearTimeout(newMessageSearchTimeout);
        const query = $(this).val().trim();

        if (query.length > 1) {
            newMessageSearchTimeout = setTimeout(function() {
                searchContactsForNewMessage(query);
            }, 300);
        } else {
            $('#searchResultsContainer').html('');
        }
    });

    // Rechercher des contacts pour nouveau message
    function searchContactsForNewMessage(query) {
        $.ajax({
            url: BASE_URL + 'chat/search_users',
            method: 'POST',
            data: { query: query },
            dataType: 'json',
            beforeSend: function() {
                $('#searchResultsContainer').html('<div class="text-center py-3"><i class="fas fa-spinner fa-spin"></i></div>');
            },
            success: function(response) {
                if (response.success) {
                    displaySearchResultsForNewMessage(response.users);
                }
            },
            error: function() {
                $('#searchResultsContainer').html('<div class="empty-search-state"><i class="fas fa-exclamation-circle"></i><p>Erreur lors de la recherche</p></div>');
            }
        });
    }

    // Afficher les résultats de recherche dans le modal
    function displaySearchResultsForNewMessage(users) {
        let html = '';
        
        if (users.length > 0) {
            users.forEach(function(user) {
                const initial = user.name ? user.name.charAt(0).toUpperCase() : '?';
                const profileImg = user.profile_picture ? 
                    `<img src="${BASE_URL}${user.profile_picture}" alt="${escapeHtml(user.name)}">` :
                    initial;

                html += `
                    <div class="search-result-item" data-user-id="${user.id}" data-user-name="${escapeHtml(user.name)}" data-user-email="${escapeHtml(user.email)}" data-user-avatar="${user.profile_picture || ''}">
                        <div class="conversation-avatar">
                            ${profileImg}
                        </div>
                        <div class="flex-grow-1">
                            <div class="fw-bold">${escapeHtml(user.name)}</div>
                            <div class="text-muted small">${escapeHtml(user.email)}</div>
                        </div>
                    </div>
                `;
            });
        } else {
            html = `
                <div class="empty-search-state">
                    <i class="fas fa-user-slash"></i>
                    <p>Aucun utilisateur trouvé</p>
                </div>
            `;
        }

        $('#searchResultsContainer').html(html);
    }

    // Sélectionner un contact
    $(document).on('click', '.search-result-item', function() {
        selectedContact = {
            id: $(this).data('user-id'),
            name: $(this).data('user-name'),
            email: $(this).data('user-email'),
            avatar: $(this).data('user-avatar')
        };

        // Afficher le contact sélectionné
        const initial = selectedContact.name.charAt(0).toUpperCase();
        const avatarHtml = selectedContact.avatar ? 
            `<img src="${BASE_URL}${selectedContact.avatar}" alt="${selectedContact.name}">` :
            initial;

        $('#selectedContactAvatar').html(avatarHtml);
        $('#selectedContactName').text(selectedContact.name);
        $('#selectedContactEmail').text(selectedContact.email);

        // Masquer la recherche, afficher le formulaire
        $('#searchResultsContainer').hide();
        $('#searchNewContact').val('').prop('disabled', true);
        $('#selectedContactContainer').slideDown(300);
        $('#newMessageContent').focus();
    });

    // Supprimer le contact sélectionné
    $('#removeSelectedContact').on('click', function() {
        selectedContact = null;
        $('#selectedContactContainer').slideUp(300);
        $('#searchNewContact').prop('disabled', false).focus();
        $('#searchResultsContainer').show().html('');
        $('#newMessageContent').val('');
    });

    // Envoyer le nouveau message
    $('#sendNewMessageBtn').on('click', function() {
        if (!selectedContact) {
            alert('Veuillez sélectionner un contact');
            return;
        }

        const content = $('#newMessageContent').val().trim();
        if (content === '') {
            alert('Veuillez écrire un message');
            $('#newMessageContent').focus();
            return;
        }

        // Désactiver le bouton
        const $btn = $(this);
        $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i>Envoi...');

        $.ajax({
            url: BASE_URL + 'chat/send_message',
            method: 'POST',
            data: {
                receiver_id: selectedContact.id,
                content: content
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    // Fermer le modal
                    $('#newMessageModal').modal('hide');
                    
                    // Rediriger vers la conversation
                    setTimeout(() => {
                        window.location.href = BASE_URL + 'chat/conversation/' + selectedContact.id;
                    }, 300);
                } else {
                    alert('Erreur: ' + response.error);
                    $btn.prop('disabled', false).html('<i class="fas fa-paper-plane me-2"></i>Envoyer');
                }
            },
            error: function() {
                alert('Erreur lors de l\'envoi du message');
                $btn.prop('disabled', false).html('<i class="fas fa-paper-plane me-2"></i>Envoyer');
            }
        });
    });

    // Réinitialiser le modal à la fermeture
    $('#newMessageModal').on('hidden.bs.modal', function() {
        selectedContact = null;
        $('#searchNewContact').val('').prop('disabled', false);
        $('#searchResultsContainer').html('').show();
        $('#selectedContactContainer').hide();
        $('#newMessageContent').val('');
        $('#sendNewMessageBtn').prop('disabled', false).html('<i class="fas fa-paper-plane me-2"></i>Envoyer');
    });

    // ==================== FIN NOUVEAU MESSAGE ====================

    // Rechercher des utilisateurs
    function searchUsers(query) {
        $.ajax({
            url: BASE_URL + 'chat/search_users',
            method: 'POST',
            data: { query: query },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    displaySearchResults(response.users);
                }
            },
            error: function() {
                console.error('Erreur lors de la recherche');
            }
        });
    }

    // Afficher les résultats de recherche
    function displaySearchResults(users) {
        let html = '';
        
        if (users.length > 0) {
            users.forEach(function(user) {
                const initial = user.name.charAt(0).toUpperCase();
                const profileImg = user.profile_picture ? 
                    `<img src="${BASE_URL}${user.profile_picture}" alt="${escapeHtml(user.name)}">` :
                    initial;

                html += `
                    <div class="conversation-item" data-contact-id="${user.id}">
                        <div class="conversation-avatar">
                            ${profileImg}
                            <span class="online-indicator"></span>
                        </div>
                        <div class="conversation-info">
                            <div class="conversation-name">
                                ${escapeHtml(user.name)}
                            </div>
                            <div class="conversation-last-message">${escapeHtml(user.email)}</div>
                        </div>
                    </div>
                `;
            });
        } else {
            html = `
                <div class="empty-state" style="padding: 60px 20px;">
                    <div class="empty-state-icon">
                        <i class="fas fa-user-slash"></i>
                    </div>
                    <h4>Aucun utilisateur trouvé</h4>
                    <p>Essayez une autre recherche</p>
                </div>
            `;
        }

        $('#conversationsList').html(html);
    }

    // Recharger les conversations
    function loadConversations() {
        location.reload();
    }

    // Mettre à jour le compteur de messages non lus
    function updateUnreadCount() {
        $.ajax({
            url: BASE_URL + 'chat/get_unread_count',
            method: 'POST',
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    let totalUnread = 0;
                    response.conversations.forEach(function(conv) {
                        totalUnread += parseInt(conv.unread_count) || 0;
                    });
                    
                    const $badge = $('#totalUnreadBadge');
                    if (totalUnread > 0) {
                        $badge.text(totalUnread > 99 ? '99+' : totalUnread).show();
                    } else {
                        $badge.hide();
                    }
                }
            }
        });
    }

    // Échapper le HTML
    function escapeHtml(text) {
        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return text.replace(/[&<>"']/g, function(m) { return map[m]; });
    }

    // Mettre à jour toutes les 10 secondes
    setInterval(updateUnreadCount, 10000);
    updateUnreadCount();

    // Animation au chargement
    $('.conversation-item').each(function(index) {
        $(this).css({
            'opacity': '0',
            'transform': 'translateX(-20px)'
        }).delay(index * 50).animate({
            'opacity': '1'
        }, 300);
        
        setTimeout(() => {
            $(this).css('transform', 'translateX(0)');
        }, index * 50);
    });
});

// Fonction helper pour afficher le temps écoulé
<?php
function time_elapsed_string($datetime, $full = false) {
    $now = new DateTime;
    $ago = new DateTime($datetime);
    $diff = $now->diff($ago);

    $diff->w = floor($diff->d / 7);
    $diff->d -= $diff->w * 7;

    $string = array(
        'y' => 'an',
        'm' => 'mois',
        'w' => 'sem',
        'd' => 'j',
        'h' => 'h',
        'i' => 'min',
        's' => 's',
    );
    
    foreach ($string as $k => &$v) {
        if ($diff->$k) {
            $v = $diff->$k . $v;
        } else {
            unset($string[$k]);
        }
    }

    if (!$full) $string = array_slice($string, 0, 1);
    return $string ? implode(', ', $string) : 'maintenant';
}
?>
</script>
