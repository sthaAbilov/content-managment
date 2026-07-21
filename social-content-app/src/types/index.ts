export type Platform = 'tiktok' | 'youtube' | 'instagram' | 'facebook';

export type AccountStatus = 'connected' | 'expiring_soon' | 'expired' | 'revoked';

// Tokens live server-side only — never in this frontend model
export interface PlatformAccount {
  id: string;
  userId: string;
  platform: Platform;
  accountName: string;
  accountId: string;
  avatarUrl?: string;
  status: AccountStatus;
  tokenExpiresAt: string | null;
  timezone: string;
}

export interface User {
  id: string;
  name: string;
  email: string;
}
