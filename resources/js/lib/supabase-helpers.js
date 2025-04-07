// resources/js/lib/supabase-helpers.js
export const createGlobalUserId = (userId) => {
    // Get BUSINESS_CODE from environment
    const businessCode = process.env.MIX_BUSINESS_CODE || 'UNKNOWN';
    
    // If userId already contains a hyphen, assume it's already a global ID
    if (userId && String(userId).includes('-')) {
        return String(userId);
    }
    
    // Create a compound ID: BUSINESS_CODE-userId
    return `${businessCode}-${userId}`;
};

export const parseGlobalUserId = (globalId) => {
    if (!globalId) return { businessCode: null, userId: null };
    
    // Handle if it's already a parsed object
    if (typeof globalId === 'object') {
        return globalId;
    }
    
    // If it doesn't contain a hyphen, it's probably a local ID
    if (!String(globalId).includes('-')) {
        return { 
            businessCode: process.env.MIX_BUSINESS_CODE || 'UNKNOWN', 
            userId: String(globalId)
        };
    }
    
    // Split the compound ID back into components
    const parts = String(globalId).split('-');
    const businessCode = parts[0];
    const userId = parts.slice(1).join('-'); // Handle if userId itself contains hyphens
    
    return { businessCode, userId };
};

// Check if a user is from the current business
export const isLocalUser = (globalId) => {
    const { businessCode } = parseGlobalUserId(globalId);
    return businessCode === (process.env.MIX_BUSINESS_CODE || 'UNKNOWN');
};

// Format a user's display name based on their origin
export const formatUserDisplayName = (user, currentBusinessCode) => {
    if (!user) return 'Unknown User';
    
    // Extract business code if this is a global ID
    let businessCode = currentBusinessCode;
    
    if (user.globalId && String(user.globalId).includes('-')) {
        const parts = String(user.globalId).split('-');
        businessCode = parts[0];
    }
    
    // Format display name
    if (businessCode && businessCode !== currentBusinessCode) {
        return `${user.name} (${businessCode})`;
    }
    
    return user.name;
};