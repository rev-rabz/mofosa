// AI Assistant Chatbot
let chatbotOpen = false;
let notificationShown = false;
let notificationTimeout;
let audioContext = null;
let notificationTimerStarted = false;

// Chatbot responses
const chatbotResponses = {
    greetings: [
        "Hello! How can I help you today?",
        "Hi there! What can I assist you with?",
        "Welcome! How may I help you?"
    ],
    booking: [
        "To book a bus, simply click on any bus company card on the homepage. You'll be redirected to their booking website.",
        "You can search for bus companies using the search bar, then click on the company you want to book with.",
        "All bus companies are listed on the homepage. Just click on your preferred company to start booking."
    ],
    contact: [
        "You can reach us at:\n📱 Phone: 0757 727 570\n📧 Email: mombasafootsoldiersassociation@gmail.com",
        "Contact us through:\n- Phone: 0757 727 570\n- Email: mombasafootsoldiersassociation@gmail.com\n- WhatsApp: Click the green button!",
        "Get in touch:\n📞 0757 727 570\n✉️ mombasafootsoldiersassociation@gmail.com"
    ],
    advertising: [
        "Interested in advertising? Check out our advertising page for packages starting at KES 5,000/month. Visit the 'Advertising' link in the menu!",
        "We offer advertising packages from KES 5,000/month. Visit our advertising page to see all options and benefits.",
        "Advertise with us! Packages start at KES 5,000/month. Click 'Advertising' in the menu for details."
    ],
    default: [
        "I'm here to help! You can ask me about:\n- Bus booking\n- Contact information\n- Advertising opportunities\n- General questions",
        "I can help you with bus bookings, contact info, advertising, or any other questions about MOFOSA.",
        "Feel free to ask about bus bookings, how to contact us, advertising options, or anything else!"
    ]
};

// Initialize chatbot
function initChatbot() {
    const chatbotToggle = document.getElementById('chatbotToggle');
    const chatbotClose = document.getElementById('chatbotClose');
    const chatbotWindow = document.getElementById('chatbotWindow');
    const chatbotSend = document.getElementById('chatbotSend');
    const chatbotInput = document.getElementById('chatbotInput');
    const chatbotMessages = document.getElementById('chatbotMessages');

    // Toggle chatbot - only add listener if not already initialized
    if (chatbotToggle && !chatbotToggle.hasAttribute('data-initialized')) {
        chatbotToggle.setAttribute('data-initialized', 'true');
        
        chatbotToggle.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            console.log('Chatbot toggle clicked');
            toggleChatbot();
            return false;
        });
        
        // Also add touch event for mobile
        chatbotToggle.addEventListener('touchend', function(e) {
            e.preventDefault();
            e.stopPropagation();
            console.log('Chatbot toggle touched');
            toggleChatbot();
            return false;
        });
    }

    // Close chatbot
    if (chatbotClose) {
        chatbotClose.addEventListener('click', function() {
            closeChatbot();
        });
    }

    // Send message on button click
    if (chatbotSend) {
        chatbotSend.addEventListener('click', function() {
            sendMessage();
        });
    }

    // Send message on Enter key
    if (chatbotInput) {
        chatbotInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                sendMessage();
            }
        });
    }

    // Show notification after 20 seconds - only start timer once
    if (!notificationTimerStarted) {
        notificationTimerStarted = true;
        console.log('Starting notification timer (20 seconds)');
        
        setTimeout(function() {
            const toggle = document.getElementById('chatbotToggle');
            const notification = document.getElementById('chatbotNotification');
            
            console.log('Notification timer fired', {
                toggle: !!toggle,
                notification: !!notification,
                chatbotOpen: chatbotOpen,
                notificationShown: notificationShown
            });
            
            if (toggle && notification && !chatbotOpen && !notificationShown) {
                console.log('Showing chatbot notification');
                showNotification();
            } else {
                console.log('Chatbot notification skipped - conditions not met');
            }
        }, 20000);
    }
}

// Toggle chatbot window
function toggleChatbot() {
    console.log('toggleChatbot called, chatbotOpen:', chatbotOpen);
    const chatbotWindow = document.getElementById('chatbotWindow');
    const chatbotToggle = document.getElementById('chatbotToggle');
    
    if (!chatbotWindow || !chatbotToggle) {
        console.error('Chatbot elements not found!', {
            window: !!chatbotWindow,
            toggle: !!chatbotToggle
        });
        return;
    }
    
    // Initialize audio context on user interaction (required by browsers)
    initAudioContext();
    
    // Prevent double-triggering with a small debounce
    if (chatbotToggle.hasAttribute('data-toggling')) {
        console.log('Toggle already in progress, ignoring');
        return;
    }
    
    chatbotToggle.setAttribute('data-toggling', 'true');
    setTimeout(() => {
        chatbotToggle.removeAttribute('data-toggling');
    }, 300);
    
    if (!chatbotOpen) {
        console.log('Opening chatbot');
        chatbotWindow.classList.add('active');
        chatbotToggle.classList.add('active');
        chatbotOpen = true;
        notificationShown = true;
        hideNotification();
        
        // Focus input
        const chatbotInput = document.getElementById('chatbotInput');
        if (chatbotInput) {
            setTimeout(() => chatbotInput.focus(), 300);
        }
    } else {
        console.log('Closing chatbot');
        closeChatbot();
    }
}

// Close chatbot
function closeChatbot() {
    const chatbotWindow = document.getElementById('chatbotWindow');
    const chatbotToggle = document.getElementById('chatbotToggle');
    
    chatbotWindow.classList.remove('active');
    chatbotToggle.classList.remove('active');
    chatbotOpen = false;
}

// Show notification
function showNotification() {
    if (notificationShown) {
        console.log('Notification already shown');
        return;
    }
    
    const notification = document.getElementById('chatbotNotification');
    const chatbotToggle = document.getElementById('chatbotToggle');
    
    console.log('showNotification called', {
        notification: !!notification,
        chatbotToggle: !!chatbotToggle
    });
    
    if (notification && chatbotToggle) {
        notification.textContent = '💬';
        notification.classList.add('show');
        chatbotToggle.classList.add('pulse');
        
        // Play notification sound
        playNotificationSound();
        
        // Show notification message bubble
        showNotificationMessage();
        
        notificationShown = true;
        
        // Hide notification after 5 seconds
        setTimeout(function() {
            hideNotification();
        }, 5000);
        
        console.log('Notification displayed');
    } else {
        console.error('Chatbot elements not found!');
    }
}

// Show notification message bubble
function showNotificationMessage() {
    const chatbotToggle = document.getElementById('chatbotToggle');
    if (!chatbotToggle) return;
    
    // Remove existing message bubble if any
    const existingBubble = document.querySelector('.chatbot-notification-bubble');
    if (existingBubble) {
        existingBubble.remove();
    }
    
    // Create message bubble
    const bubble = document.createElement('div');
    bubble.className = 'chatbot-notification-bubble';
    bubble.innerHTML = '<p>How can I help you? 👋</p>';
    
    chatbotToggle.parentElement.appendChild(bubble);
    
    // Animate in
    setTimeout(() => {
        bubble.classList.add('show');
    }, 100);
    
    // Remove after 4 seconds
    setTimeout(() => {
        bubble.classList.remove('show');
        setTimeout(() => {
            if (bubble.parentElement) {
                bubble.remove();
            }
        }, 300);
    }, 4000);
}

// Hide notification
function hideNotification() {
    const notification = document.getElementById('chatbotNotification');
    const chatbotToggle = document.getElementById('chatbotToggle');
    
    if (notification) {
        notification.classList.remove('show');
    }
    if (chatbotToggle) {
        chatbotToggle.classList.remove('pulse');
    }
}

// Initialize audio context on user interaction (required by browsers)
function initAudioContext() {
    if (!audioContext) {
        try {
            const AudioContextClass = window.AudioContext || window.webkitAudioContext;
            if (!AudioContextClass) {
                console.log('AudioContext not supported in this browser');
                return false;
            }
            
            audioContext = new AudioContextClass();
            console.log('AudioContext created, state:', audioContext.state);
            
            // Resume if suspended
            if (audioContext.state === 'suspended') {
                audioContext.resume().then(() => {
                    console.log('AudioContext resumed successfully');
                }).catch(err => {
                    console.log('Failed to resume AudioContext:', err);
                });
            }
            
            return true;
        } catch (e) {
            console.log('AudioContext creation failed:', e);
            return false;
        }
    }
    return true;
}

// Play notification sound
function playNotificationSound() {
    console.log('Attempting to play notification sound...');
    
    try {
        // Initialize audio context if needed
        if (!initAudioContext()) {
            console.log('Cannot initialize audio context');
            return;
        }
        
        // Ensure audio context is running
        if (audioContext.state === 'suspended') {
            audioContext.resume().then(() => {
                console.log('AudioContext resumed, playing sound');
                playSound();
            }).catch(err => {
                console.log('Failed to resume AudioContext:', err);
            });
        } else {
            playSound();
        }
    } catch (e) {
        console.log('Sound notification error:', e);
    }
    
    function playSound() {
        try {
            const oscillator = audioContext.createOscillator();
            const gainNode = audioContext.createGain();
            
            oscillator.connect(gainNode);
            gainNode.connect(audioContext.destination);
            
            // Pleasant notification sound (two-tone chime)
            oscillator.frequency.value = 800;
            oscillator.type = 'sine';
            
            gainNode.gain.setValueAtTime(0.15, audioContext.currentTime);
            gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.2);
            
            oscillator.start(audioContext.currentTime);
            oscillator.stop(audioContext.currentTime + 0.2);
            
            // Second tone for a chime effect
            setTimeout(() => {
                try {
                    const oscillator2 = audioContext.createOscillator();
                    const gainNode2 = audioContext.createGain();
                    
                    oscillator2.connect(gainNode2);
                    gainNode2.connect(audioContext.destination);
                    
                    oscillator2.frequency.value = 1000;
                    oscillator2.type = 'sine';
                    
                    gainNode2.gain.setValueAtTime(0.15, audioContext.currentTime);
                    gainNode2.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.15);
                    
                    oscillator2.start(audioContext.currentTime);
                    oscillator2.stop(audioContext.currentTime + 0.15);
                    
                    console.log('Notification sound played successfully');
                } catch (e2) {
                    console.log('Second tone failed:', e2);
                }
            }, 200);
            
        } catch (e) {
            console.log('Sound playback error:', e);
        }
    }
}

// Initialize audio context on any user interaction (required by browsers)
document.addEventListener('click', function initAudioOnInteraction() {
    if (!audioContext) {
        initAudioContext();
        // Remove listener after first interaction
        document.removeEventListener('click', initAudioOnInteraction);
    }
}, { once: true });

document.addEventListener('touchstart', function initAudioOnTouch() {
    if (!audioContext) {
        initAudioContext();
        document.removeEventListener('touchstart', initAudioOnTouch);
    }
}, { once: true });

// Send message
function sendMessage() {
    const chatbotInput = document.getElementById('chatbotInput');
    const chatbotMessages = document.getElementById('chatbotMessages');
    
    if (!chatbotInput || !chatbotMessages) return;
    
    const message = chatbotInput.value.trim();
    if (!message) return;
    
    // Add user message
    addMessage(message, 'user');
    chatbotInput.value = '';
    
    // Get bot response
    setTimeout(function() {
        const response = getBotResponse(message);
        addMessage(response, 'bot');
    }, 500);
}

// Add message to chat
function addMessage(text, type) {
    const chatbotMessages = document.getElementById('chatbotMessages');
    if (!chatbotMessages) return;
    
    const messageDiv = document.createElement('div');
    messageDiv.className = `chatbot-message ${type}-message`;
    
    if (type === 'bot') {
        messageDiv.innerHTML = `
            <div class="message-avatar">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                </svg>
            </div>
            <div class="message-content">
                <p>${text.replace(/\n/g, '<br>')}</p>
            </div>
        `;
    } else {
        messageDiv.innerHTML = `
            <div class="message-content">
                <p>${text}</p>
            </div>
        `;
    }
    
    chatbotMessages.appendChild(messageDiv);
    chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
}

// Get bot response based on user message
function getBotResponse(message) {
    const lowerMessage = message.toLowerCase();
    
    // Greetings
    if (lowerMessage.match(/hi|hello|hey|greetings/)) {
        return getRandomResponse(chatbotResponses.greetings);
    }
    
    // Booking
    if (lowerMessage.match(/book|booking|bus|ticket|travel|trip/)) {
        return getRandomResponse(chatbotResponses.booking);
    }
    
    // Contact
    if (lowerMessage.match(/contact|phone|email|call|reach|get in touch/)) {
        return getRandomResponse(chatbotResponses.contact);
    }
    
    // Advertising
    if (lowerMessage.match(/advert|advertising|promote|sponsor|marketing/)) {
        return getRandomResponse(chatbotResponses.advertising);
    }
    
    // Default
    return getRandomResponse(chatbotResponses.default);
}

// Get random response from array
function getRandomResponse(responses) {
    return responses[Math.floor(Math.random() * responses.length)];
}

// Initialize when DOM is ready
function startChatbot() {
    // Wait a bit to ensure all elements are loaded
    setTimeout(function() {
        console.log('Initializing chatbot...');
        const chatbotToggle = document.getElementById('chatbotToggle');
        const chatbotWindow = document.getElementById('chatbotWindow');
        
        console.log('Chatbot elements check:', {
            toggle: !!chatbotToggle,
            window: !!chatbotWindow
        });
        
        if (chatbotToggle && chatbotWindow) {
            console.log('Chatbot elements found, initializing...');
            initChatbot();
        } else {
            console.error('Chatbot elements not found:', {
                toggle: !!chatbotToggle,
                window: !!chatbotWindow
            });
        }
    }, 500);
}

// Multiple initialization strategies
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', startChatbot);
} else {
    startChatbot();
}

// Also try initializing after window load as fallback
window.addEventListener('load', function() {
    setTimeout(function() {
        const chatbotToggle = document.getElementById('chatbotToggle');
        const chatbotWindow = document.getElementById('chatbotWindow');
        
        if (chatbotToggle && chatbotWindow) {
            console.log('Fallback initialization - elements found');
            if (!chatbotToggle.hasAttribute('data-initialized')) {
                chatbotToggle.setAttribute('data-initialized', 'true');
                initChatbot();
            }
        } else {
            console.error('Fallback initialization - elements still not found');
        }
    }, 1000);
});

// Direct click handler as ultimate fallback - only if not already initialized
setTimeout(function() {
    const chatbotToggle = document.getElementById('chatbotToggle');
    if (chatbotToggle && !chatbotToggle.hasAttribute('data-initialized')) {
        console.log('Adding direct click handler as fallback');
        chatbotToggle.onclick = function(e) {
            e.preventDefault();
            e.stopPropagation();
            console.log('Direct onclick handler triggered');
            toggleChatbot();
            return false;
        };
    }
}, 2000);

