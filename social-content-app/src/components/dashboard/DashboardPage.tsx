import { Link } from 'react-router';
import { usePlatformAccountsQuery } from '../../services/accountsApi';

export default function DashboardPage() {
  const { data: accounts = [] } = usePlatformAccountsQuery();
  const healthy = accounts.filter((a) => a.status === 'connected').length;
  const needsAttention = accounts.length - healthy;

  return (
    <div className="space-y-6">
      <h1 className="text-2xl font-semibold text-white">Dashboard</h1>
      <div className="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div className="rounded-lg border border-gray-800 bg-gray-900 p-4">
          <p className="text-sm text-gray-400">Connected accounts</p>
          <p className="mt-1 text-3xl font-semibold text-white">{accounts.length}</p>
        </div>
        <div className="rounded-lg border border-gray-800 bg-gray-900 p-4">
          <p className="text-sm text-gray-400">Token health</p>
          <p className="mt-1 text-3xl font-semibold text-white">
            {needsAttention === 0 ? 'OK' : `${needsAttention} need attention`}
          </p>
        </div>
        <div className="rounded-lg border border-gray-800 bg-gray-900 p-4">
          <p className="text-sm text-gray-400">Scheduled today</p>
          <p className="mt-1 text-3xl font-semibold text-white">—</p>
          <p className="text-xs text-gray-500">Scheduling lands in Phase 4</p>
        </div>
      </div>
      <Link
        to="/accounts"
        className="inline-block rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500"
      >
        Manage accounts
      </Link>
    </div>
  );
}
