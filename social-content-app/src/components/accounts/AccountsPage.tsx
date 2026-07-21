import { FaTiktok, FaYoutube, FaInstagram, FaFacebook } from 'react-icons/fa6';
import {
  usePlatformAccountsQuery,
  useDisconnectAccountMutation,
} from '../../services/accountsApi';
import type { AccountStatus, Platform, PlatformAccount } from '../../types';

const platformMeta: Record<
  Platform,
  { label: string; icon: React.ReactNode; connectable: boolean }
> = {
  youtube: { label: 'YouTube', icon: <FaYoutube className="text-red-500" />, connectable: true },
  tiktok: { label: 'TikTok', icon: <FaTiktok />, connectable: true },
  instagram: { label: 'Instagram', icon: <FaInstagram className="text-pink-500" />, connectable: false },
  facebook: { label: 'Facebook', icon: <FaFacebook className="text-blue-500" />, connectable: false },
};

const statusMeta: Record<AccountStatus, { label: string; className: string }> = {
  connected: { label: 'Connected', className: 'bg-green-500/10 text-green-400' },
  expiring_soon: { label: 'Expiring soon', className: 'bg-yellow-500/10 text-yellow-400' },
  expired: { label: 'Expired — reconnect', className: 'bg-red-500/10 text-red-400' },
  revoked: { label: 'Revoked — reconnect', className: 'bg-red-500/10 text-red-400' },
};

function AccountCard({ account }: { account: PlatformAccount }) {
  const [disconnect, { isLoading }] = useDisconnectAccountMutation();
  const meta = platformMeta[account.platform];
  const status = statusMeta[account.status];
  const needsReconnect = account.status === 'expired' || account.status === 'revoked';

  return (
    <div className="flex items-center justify-between rounded-lg border border-gray-800 bg-gray-900 p-4">
      <div className="flex items-center gap-3">
        {account.avatarUrl ? (
          <img src={account.avatarUrl} alt="" className="h-10 w-10 rounded-full" />
        ) : (
          <div className="flex h-10 w-10 items-center justify-center rounded-full bg-gray-800 text-lg">
            {meta.icon}
          </div>
        )}
        <div>
          <p className="flex items-center gap-2 font-medium text-white">
            {meta.icon} {account.accountName}
          </p>
          <span className={`mt-1 inline-block rounded-full px-2 py-0.5 text-xs ${status.className}`}>
            {status.label}
          </span>
        </div>
      </div>
      <div className="flex gap-2">
        {needsReconnect && (
          <a
            href={`/auth/${account.platform}/redirect`}
            className="rounded-md bg-indigo-600 px-3 py-1.5 text-sm text-white hover:bg-indigo-500"
          >
            Reconnect
          </a>
        )}
        <button
          onClick={() => disconnect(account.id)}
          disabled={isLoading}
          className="rounded-md border border-gray-700 px-3 py-1.5 text-sm text-gray-300 hover:bg-gray-800 disabled:opacity-50"
        >
          Disconnect
        </button>
      </div>
    </div>
  );
}

export default function AccountsPage() {
  const { data: accounts = [], isLoading } = usePlatformAccountsQuery();

  const connectable = (Object.keys(platformMeta) as Platform[]).filter(
    (p) => platformMeta[p].connectable,
  );

  return (
    <div className="space-y-8">
      <div>
        <h1 className="text-2xl font-semibold text-white">Platform Accounts</h1>
        <p className="mt-1 text-sm text-gray-400">
          Connect the accounts you want to publish to. Tokens are stored securely on the
          server and refreshed automatically.
        </p>
      </div>

      <section className="space-y-3">
        <h2 className="text-sm font-medium uppercase tracking-wide text-gray-500">
          Connected accounts
        </h2>
        {isLoading ? (
          <p className="text-gray-400">Loading…</p>
        ) : accounts.length === 0 ? (
          <p className="text-gray-400">No accounts connected yet.</p>
        ) : (
          accounts.map((account) => <AccountCard key={account.id} account={account} />)
        )}
      </section>

      <section className="space-y-3">
        <h2 className="text-sm font-medium uppercase tracking-wide text-gray-500">
          Connect a platform
        </h2>
        <div className="flex flex-wrap gap-3">
          {connectable.map((platform) => (
            <a
              key={platform}
              href={`/auth/${platform}/redirect`}
              className="flex items-center gap-2 rounded-md border border-gray-700 bg-gray-900 px-4 py-2 text-sm text-white hover:bg-gray-800"
            >
              {platformMeta[platform].icon} Connect {platformMeta[platform].label}
            </a>
          ))}
          <span className="flex items-center gap-2 rounded-md border border-dashed border-gray-800 px-4 py-2 text-sm text-gray-500">
            <FaInstagram /> <FaFacebook /> Instagram & Facebook arrive in Phase 7
          </span>
        </div>
      </section>
    </div>
  );
}
