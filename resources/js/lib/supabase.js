// resources/js/lib/supabase.js
import { createClient } from '@supabase/supabase-js';

const supabaseUrl = 'https://necrleokwazcmupdsnin.supabase.co';
const supabaseKey = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Im5lY3JsZW9rd2F6Y211cGRzbmluIiwicm9sZSI6ImFub24iLCJpYXQiOjE3NDI2MjQ0MTUsImV4cCI6MjA1ODIwMDQxNX0.Y-vHx7vI_6TR0BUvtHEdGY_s5qsFkQR-ncZAbvchirM';

export const supabase = createClient(supabaseUrl, supabaseKey);


// Set the user ID for row-level security in Supabase
export const setSupabaseUser = (userId) => {
    if (userId) {
        // Store the Laravel user ID for use in RLS policies
        sessionStorage.setItem('supabase_user_id', userId);
        
        // If you need to use it in Supabase client directly:
        supabase.auth.setSession({
            access_token: userId,
            refresh_token: userId
        });
    }
};