// resources/js/context/ChatContext.js
import React, { createContext, useContext, useState, useEffect, useRef } from 'react';
import { supabase } from '../lib/supabase';
import axios from 'axios';
import { playNotificationSound, initializeSound } from '../lib/sound';
import { createGlobalUserId, parseGlobalUserId, isLocalUser } from '../lib/supabase-helpers';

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
    const [businessCode, setBusinessCode] = useState(process.env.MIX_BUSINESS_CODE);
    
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
                const userData = response.data;
                
                // Create a global user ID for Supabase
                const globalUserId = createGlobalUserId(userData.id);
                
                // Store both IDs for reference
                setCurrentUser({
                    ...userData,
                    id: userData.id, // Keep original ID
                    globalId: globalUserId // Add global ID
                });
                
                // Now use the global ID for subscriptions
                subscribeToConversationChanges(globalUserId);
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
                
                // Transform users to include global IDs
                const usersWithGlobalIds = response.data.map(user => ({
                    ...user,
                    globalId: createGlobalUserId(user.id)
                }));
                
                setUsers(usersWithGlobalIds);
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
                    .eq('user_id', currentUser.globalId);
                    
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
                            .find(p => p.user_id === currentUser.globalId);
                            
                        const unreadMessages = myParticipation
                            ? conv.messages.filter(msg => 
                                msg.user_id !== currentUser.globalId && 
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
                subscribeToConversationChanges(currentUser.globalId);
                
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
        
        // Parse the global user ID from the message
        const { businessCode: msgBusinessCode, userId: originalSenderId } = 
            parseGlobalUserId(newMessage.user_id);
            
        console.log('Message from business:', msgBusinessCode, 'user ID:', originalSenderId);
        
        // Check if this message is from current user (comparing global IDs)
        if (newMessage.user_id !== currentUser?.globalId) {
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
                refreshConversations(currentUser.globalId);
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
            
            if (!participations || participations.length === 0) {
                console.log('No conversations found for user');
                setConversations([]);
                return;
            }
            
            const conversationIds = participations.map(p => p.conversation_id);
            console.log('Found conversation IDs:', conversationIds);
            
            // Get conversations with last message and participants
            const { data: conversationsData, error: conversationsError } = await supabase
                .from('conversations')
                .select(`
                    id,
                    name,
                    is_group,
                    created_at,
                    conversation_participants(user_id, last_read_at),
                    messages!messages_conversation_id_fkey(id, user_id, content, created_at)
                `)
                .in('id', conversationIds)
                .order('created_at', { ascending: false });
                
            if (conversationsError) throw conversationsError;
            
            console.log('Raw conversation data from Supabase:', conversationsData);
            
            // Process conversations to get participants details
            const processedConversations = await Promise.all(
                conversationsData.map(async (conv) => {
                    // Get participant user IDs
                    const participantIds = conv.conversation_participants.map(p => {
                        console.log('Participant user_id:', p.user_id);
                        return p.user_id;
                    });
                    
                    // Fetch user details for all participants
                    // Including current user for accurate display
                    let participantsData = [];
                    
                    try {
                        // Fetch user details from your Laravel backend
                        const response = await axios.post('/chat-api/users/details', {
                            user_ids: participantIds
                        });
                        
                        if (response.data) {
                            participantsData = response.data;
                            console.log('Fetched participants data:', participantsData);
                        }
                    } catch (error) {
                        console.error('Error fetching participants:', error);
                        // Use placeholder data as fallback
                        participantsData = participantIds.map(id => ({
                            id: id.split('-')[1] || id, // Try to extract local ID from global ID
                            globalId: id,
                            name: 'User ' + id.substring(0, 5)
                        }));
                    }
                    
                    // Add current user to participants if needed
                    const hasCurrentUser = participantsData.some(p => 
                        String(p.id) === String(currentUser?.id) || 
                        String(p.globalId) === String(currentUser?.globalId)
                    );
                    
                    if (!hasCurrentUser && currentUser) {
                        participantsData.push(currentUser);
                    }
                    
                    // Sort messages to get the latest one
                    const sortedMessages = conv.messages.sort((a, b) => 
                        new Date(b.created_at) - new Date(a.created_at)
                    );
                    
                    const lastMessage = sortedMessages.length > 0 ? sortedMessages[0] : null;
                    
                    // Calculate unread count
                    const myParticipation = conv.conversation_participants
                        .find(p => p.user_id === userId);
                        
                    const unreadMessages = myParticipation
                        ? sortedMessages.filter(msg => 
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
            
            // Sort by latest message
            const sortedConversations = processedConversations.sort((a, b) => {
                const timeA = a.last_message?.created_at || a.created_at;
                const timeB = b.last_message?.created_at || b.created_at;
                return new Date(timeB) - new Date(timeA);
            });
            
            console.log('Processed conversations with participants:', sortedConversations);
            
            // Update state
            setConversations(sortedConversations);
            
            // Calculate total unread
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
					  // Add log to debug the message
					  console.log('Adding message to state:', newMessage);
					  console.log('Is from current user:', newMessage.user_id === currentUser?.globalId);
					  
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
                user_id: currentUser.globalId, // Use global ID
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
            
            // Convert the userId to a globalId if it's not already
            let otherUserGlobalId = userId;
            
            // If userId doesn't contain a hyphen, it's likely a local ID that needs to be converted
            if (!userId.includes('-')) {
                // Check if this is a user from our system first
                const userObject = users.find(u => String(u.id) === String(userId));
                if (userObject && userObject.globalId) {
                    // Use the pre-calculated global ID
                    otherUserGlobalId = userObject.globalId;
                } else {
                    // Assume it's from our system and create a global ID
                    otherUserGlobalId = createGlobalUserId(userId);
                }
            }
            
            console.log('Creating conversation between:', currentUser.globalId, 'and', otherUserGlobalId);
            
            // Check if conversation already exists
            const { data: existingConversations, error: checkError } = await supabase
                .from('conversation_participants')
                .select('conversation_id')
                .eq('user_id', currentUser.globalId);
                    
            if (checkError) throw checkError;
            
            const otherUserConversations = await supabase
                .from('conversation_participants')
                .select('conversation_id')
                .eq('user_id', otherUserGlobalId);  // Use global ID here
                    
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
                    user_id: currentUser.globalId
                });
                    
            // Add the other user as participant using global ID
            await supabase
                .from('conversation_participants')
                .insert({
                    conversation_id: newConversationId,
                    user_id: otherUserGlobalId // Now using global ID correctly
                });
            
            // Rest of the function remains unchanged
            
            // Set this as active conversation
            setActiveConversation(newConversationId);
            
            // Refresh conversations list
            refreshConversations(currentUser.globalId);
            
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
                .eq('user_id', currentUser.globalId);
                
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
            // Safety check - don't proceed with undefined userId
            if (!userId) {
                console.error('Cannot start conversation with undefined userId');
                return;
            }

            console.log('Starting conversation with userId:', userId);
            
            // First, ensure we have the user's global ID
            let targetUserId = userId;
            let targetUser = null;
            
            // Find user by either local or global ID
            const userByLocal = users.find(u => String(u.id) === String(userId));
            const userByGlobal = users.find(u => String(u.globalId) === String(userId));
            
            if (userByGlobal) {
                targetUser = userByGlobal;
                targetUserId = userByGlobal.globalId;
            } else if (userByLocal) {
                targetUser = userByLocal;
                targetUserId = userByLocal.globalId;
            } else if (userId.includes('-')) {
                // Assume it's already a global ID
                targetUserId = userId;
                // Create a placeholder user object
                const parts = userId.split('-');
                targetUser = {
                    id: parts[1] || 'unknown',
                    globalId: userId,
                    name: `User from ${parts[0]}`,
                    business_code: parts[0]
                };
            } else {
                console.warn(`User not found with id ${userId}, creating global ID`);
                targetUserId = createGlobalUserId(userId);
                // Create a placeholder user object
                targetUser = {
                    id: userId,
                    globalId: targetUserId,
                    name: `User ${userId}`,
                    business_code: process.env.MIX_BUSINESS_CODE || 'UNKNOWN' 
                };
            }
            
            console.log('Starting conversation with user:', targetUser, 'using ID:', targetUserId);
            
            // Check if conversation already exists
            const existingConversation = conversations.find(conv => 
                !conv.is_group && 
                conv.participants.some(p => {
                    // Try to match by both local and global ID
                    return String(p.id) === String(userId) || 
                           String(p.globalId) === String(userId) ||
                           String(p.id) === String(targetUserId) ||
                           String(p.globalId) === String(targetUserId);
                })
            );
            
            if (existingConversation) {
                setActiveConversation(existingConversation.id);
                fetchMessages(existingConversation.id);
            } else {
                // Create new conversation with the global ID
                const newConversationId = await createConversation(targetUserId);
                
                // Add this conversation to the list with proper participant info
                if (targetUser) {
                    setConversations(prev => {
                        const newConv = {
                            id: newConversationId,
                            name: null,
                            is_group: false,
                            participants: [currentUser, targetUser],
                            last_message: null,
                            unread_count: 0,
                            created_at: new Date().toISOString()
                        };
                        return [newConv, ...prev];
                    });
                }
                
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
				const audio = new Audio('data:audio/mp3;base64,SUQzBAAAAAAAI1RTU0UAAAAPAAADTGF2ZjU4Ljc2LjEwMAAAAAAAAAAAAAAA//tAwAAAAAAAAAAAAAAAAAAAAAAASW5mbwAAAA8AAAASAAAeMwAUFBQUFCIiIiIiIjAwMDAwMD4+Pj4+PkxMTExMWlpaWlpaZ2dnZ2d1dXV1dXWIiIiIiIiWlpaWlpaioqKioqKwsLCwsLC+vr6+vr7Ly8vLy8vY2NjY2Nje3t7e3t7q6urq6ur4+Pj4+Pj4+PgAAAAAAAAAAAAAAAD/+xDEAAPAAAGkAAAAIAAANIAAAAQAAAaQAAAAgAAA0gAAABExBTQAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA');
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