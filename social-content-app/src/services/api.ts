import { createApi, fetchBaseQuery } from '@reduxjs/toolkit/query/react';

function readCookie(name: string): string | null {
  const match = document.cookie.match(new RegExp('(^|;\\s*)' + name + '=([^;]*)'));
  return match ? decodeURIComponent(match[2]) : null;
}

export async function ensureCsrfCookie(): Promise<void> {
  if (!readCookie('XSRF-TOKEN')) {
    await fetch('/sanctum/csrf-cookie', { credentials: 'include' });
  }
}

export const api = createApi({
  reducerPath: 'api',
  baseQuery: fetchBaseQuery({
    baseUrl: '/',
    credentials: 'include',
    prepareHeaders: (headers) => {
      headers.set('Accept', 'application/json');
      const token = readCookie('XSRF-TOKEN');
      if (token) headers.set('X-XSRF-TOKEN', token);
      return headers;
    },
  }),
  tagTypes: ['User', 'PlatformAccount'],
  endpoints: () => ({}),
});
