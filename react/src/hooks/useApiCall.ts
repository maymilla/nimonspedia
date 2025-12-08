import { useState, useCallback } from "react";

interface ApiOptions extends RequestInit {
  headers?: Record<string, string>;
}

export function useApiCall() {
  const [loading, setLoading] = useState<boolean>(false);
  const [error, setError] = useState<string | null>(null);

  const call = useCallback(
    async <T = any>(url: string, options: ApiOptions = {}): Promise<T | null> => {
      setLoading(true);
      setError(null);

      try {
        const token = localStorage.getItem("token");

        const response = await fetch(url, {
          ...options,
          headers: {
            "Content-Type": "application/json",
            Authorization: token ? `Bearer ${token}` : "",
            ...options.headers,
          },
        });

        if (!response.ok) {
          if (response.status === 401) {
            localStorage.removeItem("token");
            window.location.href = "/login";
            return null;
          }
          throw new Error(`API Error: ${response.status}`);
        }

        return (await response.json()) as T;
      } catch (err: any) {
        setError(err.message);
        throw err;
      } finally {
        setLoading(false);
      }
    },
    []
  );

  return { call, loading, error };
}
