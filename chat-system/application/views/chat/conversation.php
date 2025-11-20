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
            </div>
        </div>
        
        <div class="search-box">
            <div class="search-input-wrapper">
                <i class="fas fa-search"></i>
                <input type="text" id="searchUsers" placeholder="Rechercher...">
            </div>
        </div>

        <div class="conversations-list" id="conversationsList">
            <!-- Les conversations seront chargées ici -->
        </div>
    </div>

    <!-- Panel de chat -->
    <div class="chat-panel active">
        <div class="chat-panel-header">
            <div class="chat-header-left">
                <button class="back-button" onclick="window.location.href='<?= base_url('chat') ?>'">
                    <i class="fas fa-arrow-left"></i>
                </button>
                <div class="conversation-avatar">
                    <?php if (!empty($contact_info['profile_picture'])): ?>
                        <img src="<?= base_url($contact_info['profile_picture']) ?>" alt="<?= htmlspecialchars($contact_info['name']) ?>">
                    <?php else: ?>
                        <?= strtoupper(substr($contact_info['first_name'], 0, 1)) ?>
                    <?php endif; ?>
                    <span class="online-indicator"></span>
                </div>
                <div class="chat-contact-info">
                    <div class="chat-contact-name"><?= htmlspecialchars($contact_info['name']) ?></div>
                    <div class="chat-status">
                        <span class="status-dot"></span>
                        <span id="onlineStatus">En ligne</span>
                    </div>
                </div>
            </div>
            <div class="chat-header-actions">
                <button class="chat-action-btn tooltip-custom" data-tooltip="Appel vocal">
                    <i class="fas fa-phone"></i>
                </button>
                <button class="chat-action-btn tooltip-custom" data-tooltip="Appel vidéo">
                    <i class="fas fa-video"></i>
                </button>
                <button class="chat-action-btn tooltip-custom" data-tooltip="Plus d'options">
                    <i class="fas fa-ellipsis-v"></i>
                </button>
            </div>
        </div>

        <div class="messages-container" id="messagesContainer">
            <?php if (!empty($messages)): ?>
                <?php 
                $currentDate = null;
                foreach ($messages as $msg): 
                    $messageDate = date('Y-m-d', strtotime($msg['created_at']));
                    
                    // Afficher un séparateur de date si nécessaire
                    if ($currentDate !== $messageDate):
                        $currentDate = $messageDate;
                ?>
                    <div class="date-divider">
                        <span><?= format_message_date($msg['created_at']) ?></span>
                    </div>
                <?php endif; ?>
                
                <div class="message <?= $msg['sender_id'] == $user_id ? 'sent' : 'received' ?>" data-message-id="<?= $msg['id'] ?>">
                    <div class="message-content">
                        <div class="message-bubble">
                            <?= nl2br(htmlspecialchars($msg['content'])) ?>
                        </div>
                        <div class="message-time">
                            <span><?= date('H:i', strtotime($msg['created_at'])) ?></span>
                            <?php if ($msg['sender_id'] == $user_id): ?>
                                <span class="message-status">
                                    <i class="fas fa-check-double"></i>
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-state-icon">
                        <i class="fas fa-comments"></i>
                    </div>
                    <h4>Aucun message</h4>
                    <p>Commencez la conversation en envoyant un message</p>
                </div>
            <?php endif; ?>
        </div>

        <div class="message-input-container">
            <form id="messageForm" class="message-input-wrapper">
                <div class="input-actions">
                    <button type="button" class="input-action-btn tooltip-custom" data-tooltip="Emoji">
                        <i class="far fa-smile"></i>
                    </button>
                    <button type="button" class="input-action-btn tooltip-custom" data-tooltip="Joindre un fichier">
                        <i class="fas fa-paperclip"></i>
                    </button>
                    <button type="button" class="input-action-btn tooltip-custom" data-tooltip="Image">
                        <i class="far fa-image"></i>
                    </button>
                </div>
                <textarea 
                    id="messageInput" 
                    placeholder="Écrivez votre message..." 
                    rows="1"
                    maxlength="2000"
                ></textarea>
                <button type="submit" class="send-button" id="sendButton">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </form>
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
    const CONTACT_ID = '<?= $contact_id ?>';
    let lastMessageId = <?= !empty($messages) ? end($messages)['id'] : 0 ?>;
    let isPolling = true;
    let isTyping = false;
    let typingTimeout;
    let selectedContact = null;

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

    // Auto-ajuster la hauteur du textarea
    $('#messageInput').on('input', function() {
        this.style.height = 'auto';
        this.style.height = (this.scrollHeight) + 'px';
    });

    // Auto-scroll vers le bas au chargement
    scrollToBottom(false);

    // Envoyer un message
    $('#messageForm').on('submit', function(e) {
        e.preventDefault();
        sendMessage();
    });

    // Envoyer avec Ctrl+Enter
    $('#messageInput').on('keydown', function(e) {
        if (e.ctrlKey && e.which === 13) {
            e.preventDefault();
            sendMessage();
        }
    });

    // Fonction d'envoi de message
    function sendMessage() {
        const content = $('#messageInput').val().trim();
        
        if (content === '') {
            return;
        }

        // Désactiver le bouton d'envoi
        $('#sendButton').prop('disabled', true);
        
        // Animation du bouton
        $('#sendButton').html('<i class="fas fa-spinner fa-spin"></i>');

        $.ajax({
            url: BASE_URL + 'chat/send_message',
            method: 'POST',
            data: {
                receiver_id: CONTACT_ID,
                content: content
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    // Ajouter le message à l'interface
                    appendMessage(response.message, true);
                    
                    // Vider le champ de saisie
                    $('#messageInput').val('').css('height', 'auto');
                    
                    // Mettre à jour le dernier ID de message
                    lastMessageId = response.message.id;
                    
                    // Scroll vers le bas
                    scrollToBottom();
                    
                    // Effet sonore (optionnel)
                    playSound('send');
                } else {
                    showNotification('Erreur: ' + response.error, 'error');
                }
            },
            error: function() {
                showNotification('Erreur lors de l\'envoi du message', 'error');
            },
            complete: function() {
                $('#sendButton').prop('disabled', false).html('<i class="fas fa-paper-plane"></i>');
                $('#messageInput').focus();
            }
        });
    }

    // Récupérer les nouveaux messages
    function pollNewMessages() {
        if (!isPolling) return;

        $.ajax({
            url: BASE_URL + 'chat/get_new_messages',
            method: 'POST',
            data: {
                contact_id: CONTACT_ID,
                last_message_id: lastMessageId
            },
            dataType: 'json',
            success: function(response) {
                if (response.success && response.messages.length > 0) {
                    response.messages.forEach(function(message) {
                        const isSent = message.sender_id === USER_ID;
                        appendMessage(message, isSent);
                        lastMessageId = message.id;
                        
                        if (!isSent) {
                            playSound('receive');
                        }
                    });
                    scrollToBottom();
                }
            }
        });
    }

    // Ajouter un message à l'interface
    function appendMessage(message, isSent) {
        // Retirer l'état vide s'il existe
        $('.empty-state').remove();

        const messageClass = isSent ? 'sent' : 'received';
        const time = formatTime(message.created_at);
        const statusIcon = isSent ? '<span class="message-status"><i class="fas fa-check-double"></i></span>' : '';
        
        const messageHtml = `
            <div class="message ${messageClass}" data-message-id="${message.id}">
                <div class="message-content">
                    <div class="message-bubble">
                        ${escapeHtml(message.content).replace(/\n/g, '<br>')}
                    </div>
                    <div class="message-time">
                        <span>${time}</span>
                        ${statusIcon}
                    </div>
                </div>
            </div>
        `;

        $('#messagesContainer').append(messageHtml);
    }

    // Scroll automatique vers le bas
    function scrollToBottom(smooth = true) {
        const container = document.getElementById('messagesContainer');
        if (smooth) {
            container.scrollTo({
                top: container.scrollHeight,
                behavior: 'smooth'
            });
        } else {
            container.scrollTop = container.scrollHeight;
        }
    }

    // Formater l'heure
    function formatTime(datetime) {
        const date = new Date(datetime);
        const hours = String(date.getHours()).padStart(2, '0');
        const minutes = String(date.getMinutes()).padStart(2, '0');
        return `${hours}:${minutes}`;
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

    // Notification
    function showNotification(message, type = 'info') {
        // Implémenter votre système de notification
        console.log(`[${type}] ${message}`);
    }

    // Jouer un son
    function playSound(type) {
        // Implémenter la lecture de sons si nécessaire
        // const audio = new Audio(`${BASE_URL}assets/sounds/${type}.mp3`);
        // audio.play().catch(() => {});
    }

    // Polling des nouveaux messages toutes les 2 secondes
    const pollingInterval = setInterval(pollNewMessages, 2000);

    // Charger les conversations dans le panel latéral
    function loadConversations() {
        $.ajax({
            url: BASE_URL + 'chat/get_unread_count',
            method: 'POST',
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    displayConversations(response.conversations);
                }
            }
        });
    }

    // Afficher les conversations
    function displayConversations(conversations) {
        let html = '';
        
        if (conversations.length > 0) {
            conversations.forEach(function(conv) {
                const isActive = conv.contact_id === CONTACT_ID ? 'active' : '';
                const hasUnread = conv.unread_count > 0;
                const initial = conv.contact_name ? conv.contact_name.charAt(0).toUpperCase() : '?';
                const profileImg = conv.profile_picture ? 
                    `<img src="${BASE_URL}${conv.profile_picture}" alt="${escapeHtml(conv.contact_name)}">` :
                    initial;
                
                const unreadBadge = hasUnread ? 
                    `<span class="unread-badge">${conv.unread_count}</span>` : '';
                
                const lastMsg = conv.last_message || '';
                const displayMsg = lastMsg.length > 45 ? lastMsg.substring(0, 45) + '...' : lastMsg;

                html += `
                    <div class="conversation-item ${isActive} ${hasUnread ? 'unread' : ''}" data-contact-id="${conv.contact_id}">
                        <div class="conversation-avatar">
                            ${profileImg}
                            <span class="online-indicator"></span>
                        </div>
                        <div class="conversation-info">
                            <div class="conversation-name">${escapeHtml(conv.contact_name)}</div>
                            <div class="conversation-last-message">${escapeHtml(displayMsg)}</div>
                        </div>
                        <div class="conversation-meta">
                            <div class="conversation-time">${formatTimeAgo(conv.last_message_time)}</div>
                            ${unreadBadge}
                        </div>
                    </div>
                `;
            });
        } else {
            html = `
                <div class="empty-state" style="padding: 60px 20px;">
                    <div class="empty-state-icon">
                        <i class="fas fa-comments"></i>
                    </div>
                    <h4>Aucune conversation</h4>
                </div>
            `;
        }

        $('#conversationsList').html(html);
    }

    // Formater le temps écoulé
    function formatTimeAgo(datetime) {
        const now = new Date();
        const past = new Date(datetime);
        const diffMs = now - past;
        const diffMins = Math.floor(diffMs / 60000);
        const diffHours = Math.floor(diffMs / 3600000);
        const diffDays = Math.floor(diffMs / 86400000);

        if (diffMins < 1) return 'maintenant';
        if (diffMins < 60) return `${diffMins}min`;
        if (diffHours < 24) return `${diffHours}h`;
        if (diffDays < 7) return `${diffDays}j`;
        return past.toLocaleDateString('fr-FR', { day: 'numeric', month: 'short' });
    }

    // Clic sur une conversation
    $(document).on('click', '.conversation-item', function() {
        const contactId = $(this).data('contact-id');
        if (contactId !== CONTACT_ID) {
            window.location.href = BASE_URL + 'chat/conversation/' + contactId;
        }
    });

    // Recherche d'utilisateurs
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
            }
        });
    }

    // Afficher les résultats de recherche
    function displaySearchResults(users) {
        let html = '';
        
        if (users.length > 0) {
            users.forEach(function(user) {
                const initial = user.name ? user.name.charAt(0).toUpperCase() : '?';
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
                            <div class="conversation-name">${escapeHtml(user.name)}</div>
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
                </div>
            `;
        }

        $('#conversationsList').html(html);
    }

    // Charger les conversations au démarrage
    loadConversations();

    // Mettre à jour les conversations toutes les 10 secondes
    setInterval(loadConversations, 10000);

    // Focus automatique sur le champ de saisie
    $('#messageInput').focus();

    // Nettoyer le polling quand on quitte la page
    $(window).on('beforeunload', function() {
        isPolling = false;
        clearInterval(pollingInterval);
    });

    // Animation d'entrée des messages
    $('.message').each(function(index) {
        $(this).css({
            'opacity': '0',
            'transform': 'translateY(20px)'
        }).delay(index * 30).animate({
            'opacity': '1'
        }, 300);
        
        setTimeout(() => {
            $(this).css('transform', 'translateY(0)');
        }, index * 30);
    });
});

// Fonction PHP helper pour formater la date
<?php
function format_message_date($datetime) {
    $date = new DateTime($datetime);
    $now = new DateTime();
    $diff = $now->diff($date);

    if ($diff->days == 0) {
        return "Aujourd'hui";
    } elseif ($diff->days == 1) {
        return "Hier";
    } elseif ($diff->days < 7) {
        return $date->format('l');
    } else {
        return $date->format('d/m/Y');
    }
}
?>
</script>
