export interface UserFlags {
  checkout: boolean;
  chat: boolean;
  auction: boolean;
}

export interface User {
  id: number;
  name: string;
  email: string;
  role: string;
  balance: number;
  createdAt: string | Date;
  flags: UserFlags;
}
