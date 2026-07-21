import { api } from './api';
import type { PlatformAccount } from '../types';

export const accountsApi = api.injectEndpoints({
  endpoints: (build) => ({
    platformAccounts: build.query<PlatformAccount[], void>({
      query: () => 'api/platform-accounts',
      transformResponse: (response: { data: PlatformAccount[] }) => response.data,
      providesTags: ['PlatformAccount'],
    }),
    disconnectAccount: build.mutation<void, string>({
      query: (id) => ({ url: `api/platform-accounts/${id}`, method: 'DELETE' }),
      invalidatesTags: ['PlatformAccount'],
    }),
  }),
});

export const { usePlatformAccountsQuery, useDisconnectAccountMutation } = accountsApi;
