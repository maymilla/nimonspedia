
import "../../styles/user-table.css";
import type { User } from "../../types/User";

const ITEMS_PER_PAGE = 5;

// export interface User {
//   id: number;
//   name: string;
//   email: string;
//   role: string;
//   balance: number;
//   createdAt: string | Date;
//   flags?: Record<string, boolean>;
// }

interface UserTableProps {
  users: User[];
  loading: boolean;
  currentPage: number;
  totalUsers: number;
  onPageChange: (page: number) => void;
  onManageFlags: (user: User) => void;
}

export default function UserTable({
  users,
  loading,
  currentPage,
  totalUsers,
  onPageChange,
  onManageFlags,
}: UserTableProps) {
  const totalPages = Math.ceil(totalUsers / ITEMS_PER_PAGE);
  const paginatedUsers = users.slice(
    (currentPage - 1) * ITEMS_PER_PAGE,
    currentPage * ITEMS_PER_PAGE
  );

  if (loading) {
    return <div className="loading">Loading...</div>;
  }

  if (users.length === 0) {
    return <div className="empty-state">Tidak ada user ditemukan</div>;
  }

  return (
    <div className="user-table-section">
      <h2>Daftar User</h2>

      <div className="table-wrapper">
        <table className="user-table">
          <thead>
            <tr>
              <th>ID</th>
              <th>Nama</th>
              <th>Email</th>
              <th>Role</th>
              <th>Balance</th>
              <th>Tanggal Daftar</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            {paginatedUsers.map((user) => (
              <tr key={user.id}>
                <td>#{user.id}</td>
                <td>{user.name}</td>
                <td>{user.email}</td>
                <td>{user.role}</td>
                <td>Rp {user.balance.toLocaleString()}</td>
                <td>
                  {new Date(user.createdAt).toLocaleDateString("id-ID")}
                </td>
                <td>
                  <button
                    className="btn btn-sm btn-primary"
                    onClick={() => onManageFlags(user)}
                  >
                    Kelola Flags
                  </button>
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>

      {/* Pagination */}
      <div className="pagination">
        <button
          className="btn btn-sm"
          onClick={() => onPageChange(currentPage - 1)}
          disabled={currentPage === 1}
        >
          Sebelumnya
        </button>

        <span className="pagination-info">
          Halaman {currentPage} dari {totalPages}
        </span>

        <button
          className="btn btn-sm"
          onClick={() => onPageChange(currentPage + 1)}
          disabled={currentPage === totalPages}
        >
          Selanjutnya
        </button>
      </div>
    </div>
  );
}
