// resources/js/context/ChatContext.js
import React, { createContext, useContext, useState, useEffect, useRef } from 'react';
import { supabase } from '../lib/supabase';
import axios from 'axios';
import { playNotificationSound, initializeSound } from '../lib/sound';

// Create context
const ChatContext = createContext();

// Export the context consumer hook
export const useChat = () => useContext(ChatContext);

// Provider component
export const ChatProvider = ({ children }) => {
    const [isOpen, setIsOpen] = useState(false);
    const [users, setUsers] = useState([]);
    const [activeConversation, setActiveConversation] = useState(null);
    const [conversations, setConversations] = useState([]);
    const [messages, setMessages] = useState({});
    const [unreadCount, setUnreadCount] = useState(0);
    const [loading, setLoading] = useState(true);
    const [currentUser, setCurrentUser] = useState(null);
    const [error, setError] = useState(null);
    const [notificationsEnabled, setNotificationsEnabled] = useState(false);
    const [soundEnabled, setSoundEnabled] = useState(false);
    const [userHasInteracted, setUserHasInteracted] = useState(false);
    
    const messageSubscriptions = useRef({});
    
    // Initialize sound system
    useEffect(() => {
        initializeSound();
        
        // Set up event listeners to track user interaction
        const markAsInteracted = () => {
            setUserHasInteracted(true);
            document.removeEventListener('click', markAsInteracted);
            document.removeEventListener('keydown', markAsInteracted);
        };
        
        document.addEventListener('click', markAsInteracted);
        document.addEventListener('keydown', markAsInteracted);
        
        return () => {
            document.removeEventListener('click', markAsInteracted);
            document.removeEventListener('keydown', markAsInteracted);
        };
    }, []);
    
    // Get current authenticated user
    useEffect(() => {
        const fetchCurrentUser = async () => {
            try {
                // Get the current user from Laravel using auth middleware
                const response = await axios.get('/chat-api/user');
                setCurrentUser(response.data);
            } catch (error) {
                console.error('Error fetching current user:', error);
                setError('Failed to load user data');
            }
        };
        
        fetchCurrentUser();
    }, []);
    
    // Fetch users from Laravel
    useEffect(() => {
        const fetchUsers = async () => {
            try {
                // Fetch all users except current user
                const response = await axios.get('/chat-api/users');
                console.log('Fetched users:', response.data); // Debug log
                setUsers(response.data);
            } catch (error) {
                console.error('Error fetching users:', error);
                setError('Failed to load users');
            }
        };
        
        fetchUsers();
    }, []);
    
    // Fetch conversations when current user is loaded
    useEffect(() => {
        if (!currentUser) return;
        
        const fetchConversations = async () => {
            try {
                setLoading(true);
                
                // Get all conversations this user is part of
                const { data: participations, error: participationsError } = await supabase
                    .from('conversation_participants')
                    .select('conversation_id')
                    .eq('user_id', currentUser.id);
                    
                if (participationsError) throw participationsError;
                
                if (participations.length === 0) {
                    setConversations([]);
                    setLoading(false);
                    return;
                }
                
                const conversationIds = participations.map(p => p.conversation_id);
                
                // Get conversations with last message and participants
                const { data: conversationsData, error: conversationsError } = await supabase
                    .from('conversations')
                    .select(`
                        id,
                        name,
                        is_group,
                        created_at,
                        conversation_participants(user_id, last_read_at),
                        messages(id, user_id, content, created_at)
                    `)
                    .in('id', conversationIds)
                    .order('created_at', { ascending: false });
                    
                if (conversationsError) throw conversationsError;
                
                // Process conversations to get last message and unread count
                const processedConversations = await Promise.all(
                    conversationsData.map(async (conv) => {
                        // Get conversation participants' user details from Laravel
                        const participantIds = conv.conversation_participants.map(p => p.user_id);
                        
                        // Replace this with your actual API call to get user details
                        const { data: participantsData } = await axios.post('/chat-api/users/details', {
                            user_ids: participantIds
                        });
                        
                        // Sort messages to get the latest one
                        const lastMessage = conv.messages.length > 0 
                            ? conv.messages.sort((a, b) => 
                                new Date(b.created_at) - new Date(a.created_at))[0]
                            : null;
                        
                        // Calculate unread count
                        const myParticipation = conv.conversation_participants
                            .find(p => p.user_id === currentUser.id);
                            
                        const unreadMessages = myParticipation
                            ? conv.messages.filter(msg => 
                                msg.user_id !== currentUser.id && 
                                new Date(msg.created_at) > new Date(myParticipation.last_read_at)
                              ).length
                            : 0;
                            
                        return {
                            id: conv.id,
                            name: conv.name,
                            is_group: conv.is_group,
                            participants: participantsData,
                            last_message: lastMessage,
                            unread_count: unreadMessages,
                            created_at: conv.created_at
                        };
                    })
                );
                
                // Sort conversations by latest message
                const sortedConversations = processedConversations.sort((a, b) => {
                    const timeA = a.last_message?.created_at || a.created_at;
                    const timeB = b.last_message?.created_at || b.created_at;
                    return new Date(timeB) - new Date(timeA);
                });
                
                setConversations(sortedConversations);
                
                // Calculate total unread count
                const totalUnread = sortedConversations.reduce(
                    (sum, conv) => sum + (conv.unread_count || 0), 0
                );
                setUnreadCount(totalUnread);
                
                setLoading(false);
                
                // Subscribe to changes in conversations
                subscribeToConversationChanges(currentUser.id);
                
            } catch (error) {
                console.error('Error fetching conversations:', error);
                setError('Failed to load conversations');
                setLoading(false);
            }
        };
        
        fetchConversations();
        
        return () => {
            // Cleanup subscriptions
            Object.values(messageSubscriptions.current).forEach(subscription => {
                subscription.unsubscribe();
            });
        };
    }, [currentUser]);
    
    // Subscribe to conversation changes for real-time updates
    const subscribeToConversationChanges = (userId) => {
        console.log('Setting up realtime subscriptions for user:', userId);
        
        // Clean up any existing subscriptions
        Object.values(messageSubscriptions.current).forEach(sub => {
            if (sub && sub.unsubscribe) sub.unsubscribe();
        });
        
        // Reset subscriptions object
        messageSubscriptions.current = {};
        
        // Create a single channel for all messages
        const messagesChannel = supabase
            .channel('public:messages')
            .on('postgres_changes', 
                { 
                    event: 'INSERT', 
                    schema: 'public', 
                    table: 'messages' 
                },
                payload => {
                    console.log('New message received via subscription:', payload);
                    handleNewMessage(payload);
                })
            .subscribe(status => {
                console.log('Message subscription status:', status);
            });
        
        // Store the subscription
        messageSubscriptions.current.messages = messagesChannel;
        
        // Debug log
        console.log('Subscriptions set up:', messageSubscriptions.current);
    };
    
    // Handle new messages from subscription
    const handleNewMessage = async (payload) => {
        const newMessage = payload.new;
        console.log('Handling new message:', newMessage);
        
        // Double check if current user exists
        if (!currentUser) {
            console.error('Current user not available for message handling');
            return;
        }
        
        // Debug the IDs to find the issue
        console.log('Message user ID:', newMessage.user_id, 'type:', typeof newMessage.user_id);
        console.log('Current user ID:', currentUser?.id, 'type:', typeof currentUser?.id);
        
        // SKIP THE CONVERSATION CHECK - This is causing the issue
        // Instead, just check if the message is from someone else and notify
        
        // Update messages state - we'll do this regardless of conversation check
        setMessages(prevMessages => {
            const conversationMessages = [...(prevMessages[newMessage.conversation_id] || [])];
            
            // Add message if it doesn't exist
            if (!conversationMessages.some(msg => msg.id === newMessage.id)) {
                conversationMessages.push(newMessage);
            }
            
            return {
                ...prevMessages,
                [newMessage.conversation_id]: conversationMessages.sort(
                    (a, b) => new Date(a.created_at) - new Date(b.created_at)
                )
            };
        });
        
        // If the message is from someone else, show notification
        // Convert both IDs to strings for proper comparison
        if (String(newMessage.user_id) !== String(currentUser?.id)) {
            console.log('New message received from someone else');
            
            // Find the conversation to get sender details
            const conversation = conversations.find(c => String(c.id) === String(newMessage.conversation_id));
            const isActiveConversation = activeConversation === newMessage.conversation_id && isOpen;
            
            console.log('Is active conversation?', isActiveConversation, 
                'Active conv:', activeConversation, 
                'Message conv:', newMessage.conversation_id,
                'Chat open:', isOpen);
            
            // Don't show notification if user is already viewing this conversation
            if (!isActiveConversation) {
                console.log('User is not viewing this conversation, showing notification');
                
                // Find sender name - handle case where conversation might not be found in state yet
                let senderName = "New message";
                if (conversation) {
                    if (!conversation.is_group) {
                        const otherUser = conversation.participants?.find(p => String(p.id) !== String(currentUser?.id));
                        senderName = otherUser?.name || "Someone";
                    } else {
                        senderName = conversation.name || "Group chat";
                    }
                }
                
                // Play sound ONLY when conversation is not active
                console.log('Playing notification sound');
                playSound();
                
                // Show browser notification if permission is granted
                if (Notification.permission === 'granted') {
                    try {
                        const notification = new Notification(senderName, {
                            body: newMessage.content.substring(0, 50) + (newMessage.content.length > 50 ? '...' : ''),
                            icon: '/favicon.ico'
                        });
                        
                        notification.onclick = () => {
                            window.focus();
                            setIsOpen(true);
                            setActiveConversation(newMessage.conversation_id);
                        };
                    } catch (e) {
                        console.error('Error creating notification:', e);
                    }
                }
                
                // Use our custom notification system
                if (window.showNotification) {
                    const notificationText = `${senderName}: ${newMessage.content.substring(0, 50)}${newMessage.content.length > 50 ? '...' : ''}`;
                    window.showNotification(notificationText);
                }
            } else {
                console.log('User is already viewing this conversation, skipping notification');
            }
            
            // Always update conversation with new message
            setConversations(prevConversations => {
                const existingConv = prevConversations.find(c => String(c.id) === String(newMessage.conversation_id));
                
                // If conversation exists, update it
                if (existingConv) {
                    return prevConversations.map(conv => {
                        if (String(conv.id) === String(newMessage.conversation_id)) {
                            const isActive = activeConversation === conv.id && isOpen;
                            const newUnreadCount = isActive ? conv.unread_count : (conv.unread_count || 0) + 1;
                                
                            return {
                                ...conv,
                                last_message: newMessage,
                                unread_count: newUnreadCount
                            };
                        }
                        return conv;
                    }).sort((a, b) => {
                        const timeA = a.last_message?.created_at || a.created_at;
                        const timeB = b.last_message?.created_at || b.created_at;
                        return new Date(timeB) - new Date(timeA);
                    });
                }
                
                // If conversation doesn't exist in state, fetch it
                refreshConversations(currentUser.id);
                return prevConversations;
            });
            
            // Update total unread count
            if (activeConversation !== newMessage.conversation_id || !isOpen) {
                setUnreadCount(prev => prev + 1);
            }
        } else {
            console.log('This is our own message, no notification needed');
        }
    };
    
    // Refresh conversations list
    const refreshConversations = async (userId) => {
        console.log('Refreshing conversations for user:', userId);
        try {
            // Get all conversations this user is part of
            const { data: participations, error: participationsError } = await supabase
                .from('conversation_participants')
                .select('conversation_id')
                .eq('user_id', userId);
                
            if (participationsError) throw participationsError;
            
            if (participations.length === 0) {
                console.log('No conversations found for user');
                setConversations([]);
                return;
            }

			// At the top of your component, add a ref for valid conversation IDs
			const validConversationIds = useRef(new Set());
            
			const conversationIds = participations.map(p => p.conversation_id);
            console.log('Found conversation IDs:', conversationIds);
  
			// Update our valid IDs cache
			conversationIds.forEach(id => validConversationIds.current.add(id));

            // Get conversations with last message and participants
            const { data: conversationsData, error: conversationsError } = await supabase
                .from('conversations')
                .select(`
                    id,
                    name,
                    is_group,
                    created_at,
                    conversation_participants(user_id, last_read_at),
                    messages(id, user_id, content, created_at)
                `)
                .in('id', conversationIds)
                .order('created_at', { ascending: false });
                
            if (conversationsError) throw conversationsError;
            
            console.log('Fetched conversation data:', conversationsData);
            
            // Process conversations to get last message and unread count
            const processedConversations = await Promise.all(
                conversationsData.map(async (conv) => {
                    // Get conversation participants' user details from Laravel
                    const participantIds = conv.conversation_participants.map(p => p.user_id);
                    
                    // Replace this with your actual API call to get user details
                    const { data: participantsData } = await axios.post('/chat-api/users/details', {
                        user_ids: participantIds
                    });
                    
                    // Sort messages to get the latest one
                    const lastMessage = conv.messages.length > 0 
                        ? conv.messages.sort((a, b) => 
                            new Date(b.created_at) - new Date(a.created_at))[0]
                        : null;
                    
                    // Calculate unread count
                    const myParticipation = conv.conversation_participants
                        .find(p => p.user_id === userId);
                        
                    const unreadMessages = myParticipation
                        ? conv.messages.filter(msg => 
                            msg.user_id !== userId && 
                            (!myParticipation.last_read_at || 
                             new Date(msg.created_at) > new Date(myParticipation.last_read_at))
                          ).length
                        : 0;
                        
                    return {
                        id: conv.id,
                        name: conv.name,
                        is_group: conv.is_group,
                        participants: participantsData,
                        last_message: lastMessage,
                        unread_count: unreadMessages,
                        created_at: conv.created_at
                    };
                })
            );
            
            // Sort conversations by latest message
            const sortedConversations = processedConversations.sort((a, b) => {
                const timeA = a.last_message?.created_at || a.created_at;
                const timeB = b.last_message?.created_at || b.created_at;
                return new Date(timeB) - new Date(timeA);
            });
            
            console.log('Updated conversations:', sortedConversations);
            
            // Update state
            setConversations(sortedConversations);
            
            // Calculate total unread count
            const totalUnread = sortedConversations.reduce(
                (sum, conv) => sum + (conv.unread_count || 0), 0
            );
            setUnreadCount(totalUnread);
            
        } catch (error) {
            console.error('Error refreshing conversations:', error);
        }
    };
    
    // Fetch messages for a conversation
    const fetchMessages = async (conversationId) => {
        try {
            setLoading(true);
            
            const { data: messagesData, error: messagesError } = await supabase
                .from('messages')
                .select('*')
                .eq('conversation_id', conversationId)
                .order('created_at', { ascending: true });
                
            if (messagesError) throw messagesError;
            
            setMessages(prev => ({
                ...prev,
                [conversationId]: messagesData
            }));
            
            // Subscribe to new messages for this conversation
            subscribeToConversationMessages(conversationId);
            
            setLoading(false);
            
            // Mark conversation as read
            markConversationAsRead(conversationId);
            
        } catch (error) {
            console.error('Error fetching messages:', error);
            setError('Failed to load messages');
            setLoading(false);
        }
    };
    
    // Subscribe to messages for a specific conversation
    const subscribeToConversationMessages = (conversationId) => {
        // Unsubscribe from previous subscription for this conversation if it exists
        if (messageSubscriptions.current[`conversation-${conversationId}`]) {
            messageSubscriptions.current[`conversation-${conversationId}`].unsubscribe();
        }
        
        // Create new subscription
        const subscription = supabase
            .channel(`conversation-${conversationId}`)
            .on('postgres_changes', {
                event: 'INSERT',
                schema: 'public',
                table: 'messages',
                filter: `conversation_id=eq.${conversationId}`
            }, (payload) => {
                const newMessage = payload.new;
                
                setMessages(prevMessages => {
                    const conversationMessages = [...(prevMessages[conversationId] || [])];
                    
                    // Add message if it doesn't exist
                    if (!conversationMessages.some(msg => msg.id === newMessage.id)) {
                        conversationMessages.push(newMessage);
                    }
                    
                    return {
                        ...prevMessages,
                        [conversationId]: conversationMessages.sort(
                            (a, b) => new Date(a.created_at) - new Date(b.created_at)
                        )
                    };
                });
                
                // If the user is currently viewing this conversation,
                // mark it as read automatically
                if (activeConversation === conversationId && isOpen && newMessage.user_id !== currentUser.id) {
                    markConversationAsRead(conversationId);
                }
            })
            .subscribe();
        
        // Store subscription
        messageSubscriptions.current[`conversation-${conversationId}`] = subscription;
    };
    
    // Send a new message
    const sendMessage = async (conversationId, content) => {
        try {
            if (!currentUser || !conversationId || !content.trim()) return;
            
            const newMessage = {
                conversation_id: conversationId,
                user_id: currentUser.id,
                content: content.trim(),
                client_user_id: 'authenticated-user' // This is the SESSION_USER in Supabase
            };
            
            const { data, error } = await supabase
                .from('messages')
                .insert(newMessage)
                .select();
                
            if (error) throw error;
            
            // The message will automatically appear via the subscription
            
            return data[0];
        } catch (error) {
            console.error('Error sending message:', error);
            setError('Failed to send message');
            throw error;
        }
    };
    
    // Create a new conversation with a user
    const createConversation = async (userId) => {
        try {
            if (!currentUser || !userId) return;
            
            // Check if conversation already exists
            const { data: existingConversations, error: checkError } = await supabase
                .from('conversation_participants')
                .select('conversation_id')
                .eq('user_id', currentUser.id);
                
            if (checkError) throw checkError;
            
            const otherUserConversations = await supabase
                .from('conversation_participants')
                .select('conversation_id')
                .eq('user_id', userId);
                
            if (otherUserConversations.error) throw otherUserConversations.error;
            
            // Find common conversations
            const myConvIds = existingConversations.map(c => c.conversation_id);
            const otherConvIds = otherUserConversations.data.map(c => c.conversation_id);
            
            const commonConvIds = myConvIds.filter(id => otherConvIds.includes(id));
            
            // Check if these are 1:1 conversations (not groups)
            if (commonConvIds.length > 0) {
                const { data: potentialConversations, error: potentialError } = await supabase
                    .from('conversations')
                    .select('id, is_group')
                    .in('id', commonConvIds)
                    .eq('is_group', false);
                    
                if (potentialError) throw potentialError;
                
                if (potentialConversations.length > 0) {
                    // Use the existing conversation
                    setActiveConversation(potentialConversations[0].id);
                    return potentialConversations[0].id;
                }
            }
            
            // Create a new conversation
            const { data: conversation, error: convError } = await supabase
                .from('conversations')
                .insert({ is_group: false })
                .select();
                
            if (convError) throw convError;
            
            const newConversationId = conversation[0].id;
            
            // Add current user as participant
            await supabase
                .from('conversation_participants')
                .insert({
                    conversation_id: newConversationId,
                    user_id: currentUser.id
                });
                
            // Add the other user as participant
            await supabase
                .from('conversation_participants')
                .insert({
                    conversation_id: newConversationId,
                    user_id: userId
                });
                
            // Set this as active conversation
            setActiveConversation(newConversationId);
            
            // Refresh conversations list
            refreshConversations(currentUser.id);
            
            return newConversationId;
        } catch (error) {
            console.error('Error creating conversation:', error);
            setError('Failed to create conversation');
            throw error;
        }
    };
    
    // Mark a conversation as read
    const markConversationAsRead = async (conversationId) => {
        try {
            if (!currentUser || !conversationId) return;
            
            // Update last_read_at timestamp
            const { error } = await supabase
                .from('conversation_participants')
                .update({ last_read_at: new Date().toISOString() })
                .eq('conversation_id', conversationId)
                .eq('user_id', currentUser.id);
                
            if (error) throw error;
            
            // Update local state
            setConversations(prevConversations => 
                prevConversations.map(conv => 
                    conv.id === conversationId 
                        ? { ...conv, unread_count: 0 }
                        : conv
                )
            );
            
            // Recalculate total unread count
            setConversations(prevConversations => {
                const totalUnread = prevConversations.reduce(
                    (sum, conv) => sum + (conv.unread_count || 0), 0
                );
                setUnreadCount(totalUnread);
                return prevConversations;
            });
            
        } catch (error) {
            console.error('Error marking conversation as read:', error);
        }
    };
    
    // Toggle chat open/closed
    const toggleChat = () => {
        setIsOpen(prev => !prev);
    };
    
    // Start a conversation with a user
    const startConversation = async (userId) => {
        try {
            // Check if conversation already exists
            const existingConversation = conversations.find(conv => 
                !conv.is_group && 
                conv.participants.some(p => p.id.toString() === userId.toString())
            );
            
            if (existingConversation) {
                setActiveConversation(existingConversation.id);
                fetchMessages(existingConversation.id);
            } else {
                // Find user details before creating conversation
                const user = users.find(u => u.id.toString() === userId.toString());
                if (!user) {
                    console.error('User not found:', userId);
                    setError('User not found');
                    return;
                }
                
                const newConversationId = await createConversation(userId);
                
                // Add this conversation to the list with proper participant info
                setConversations(prev => {
                    const newConv = {
                        id: newConversationId,
                        name: null,
                        is_group: false,
                        participants: [currentUser, user], // Include both participants
                        last_message: null,
                        unread_count: 0,
                        created_at: new Date().toISOString()
                    };
                    return [newConv, ...prev];
                });
                
                // Set active and fetch messages
                setActiveConversation(newConversationId);
                fetchMessages(newConversationId);
            }
        } catch (error) {
            console.error('Error starting conversation:', error);
            setError('Failed to start conversation');
        }
    };
    
    // Close current conversation
    const closeConversation = () => {
        setActiveConversation(null);
    };

    // Add this effect to request notification permission
    useEffect(() => {
        const requestNotificationPermission = async () => {
            if ("Notification" in window) {
                const permission = await Notification.requestPermission();
                setNotificationsEnabled(permission === "granted");
            }
        };
        
        requestNotificationPermission();
    }, []);

    // Add this effect
    useEffect(() => {
        // Set up event listener to enable sound after user interaction
        const enableSound = () => {
            setSoundEnabled(true);
            document.removeEventListener('click', enableSound);
            document.removeEventListener('keydown', enableSound);
            console.log('Sound enabled after user interaction');
        };
        
        // Listen for any user interaction to enable sound
        document.addEventListener('click', enableSound);
        document.addEventListener('keydown', enableSound);
        
        return () => {
            document.removeEventListener('click', enableSound);
            document.removeEventListener('keydown', enableSound);
        };
    }, []);

    // Then modify the playNotificationSound function to check if sound is enabled
    const playSound = () => {
		console.log('PlaySound called');
		
		try {
			// Call sound function directly
			playNotificationSound();
			console.log('Notification sound played directly');
			
			// Also use browser notifications
			if (window.showNotification) {
				window.showNotification('New message received');
			}
		} catch (e) {
			console.error('Error in playSound:', e);
			
			// Fallback direct call using Audio API
			try {
				const audio = new Audio('data:audio/mp3;base64,SUQzBAAAAAAAI1RTU0UAAAAPAAADTGF2ZjU4Ljc2LjEwMAAAAAAAAAAAAAAA//tAwAAAAAAAAAAAAAAAAAAAAAAASW5mbwAAAA8AAAASAAAeMwAUFBQUFCIiIiIiIjAwMDAwMD4+Pj4+PkxMTExMWlpaWlpaZ2dnZ2d1dXV1dXWIiIiIiIiWlpaWlpaioqKioqKwsLCwsLC+vr6+vr7Ly8vLy8vY2NjY2Nje3t7e3t7q6urq6ur4+Pj4+PgAAAAAAAAAAAAAAAD/+xDEAAPAAAGkAAAAIAAANIAAAAQAAAaQAAAAgAAA0gAAABExBTQAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA');
				audio.play();
				console.log('Fallback sound played');
			} catch (audioErr) {
				console.error('Fallback sound failed:', audioErr);
			}
		}
	};

    return (
        <ChatContext.Provider value={{
            isOpen,
            toggleChat,
            users,
            conversations,
            activeConversation,
            startConversation,
            closeConversation,
            messages,
            fetchMessages,
            sendMessage,
            markConversationAsRead,
            unreadCount,
            loading,
            error,
            currentUser
        }}>
            {children}
        </ChatContext.Provider>
    );
};