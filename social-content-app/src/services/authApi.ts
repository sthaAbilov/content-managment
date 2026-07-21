import { api, ensureCsrfCookie } from './api';
import type { User } from '../types';

export const authApi = api.injectEndpoints({
  endpoints: (build) => ({
    currentUser: build.query<User, void>({
      query: () => 'api/user',
      providesTags: ['User'],
    }),
    login: build.mutation<void, { email: string; password: string }>({
      queryFn: async (credentials, _api, _extra, baseQuery) => {
        await ensureCsrfCookie();
        const result = await baseQuery({
          url: 'login',
          method: 'POST',
          body: credentials,
        });
        if (result.error) return { error: result.error };
        return { data: undefined };
      },
      invalidatesTags: ['User', 'PlatformAccount'],
    }),
    logout: build.mutation<void, void>({
      query: () => ({ url: 'logout', method: 'POST' }),
      invalidatesTags: ['User', 'PlatformAccount'],
    }),
  }),
});

export const { useCurrentUserQuery, useLoginMutation, useLogoutMutation } = authApi;
