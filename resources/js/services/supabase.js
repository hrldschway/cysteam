import { createClient } from '@supabase/supabase-js';

const supabaseUrl = process.env.MIX_SUPABASE_URL;
const supabaseKey = process.env.MIX_SUPABASE_KEY;

const supabase = createClient(supabaseUrl, supabaseKey, {
	auth: {
	  persistSession: false
	},
	global: {
	  headers: {
		'apikey': supabaseKey,
		'Content-Type': 'application/json',
		'Prefer': 'return=representation'
	  }
	}
  });
  
  export const setSupabaseAuthToken = () => true;

export default supabase;