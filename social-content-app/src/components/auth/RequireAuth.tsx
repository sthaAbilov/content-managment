import { Navigate, Outlet } from 'react-router';
import { useCurrentUserQuery } from '../../services/authApi';

export default function RequireAuth() {
  const { isLoading, isError } = useCurrentUserQuery();

  if (isLoading) {
    return (
      <div className="min-h-screen flex items-center justify-center bg-gray-950 text-gray-400">
        Loading…
      </div>
    );
  }
  if (isError) return <Navigate to="/login" replace />;
  return <Outlet />;
}
