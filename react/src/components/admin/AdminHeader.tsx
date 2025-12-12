import "../../styles/admin-header.css";

interface AdminHeaderProps {
  onLogout: () => void;
  adminName?: string;
  adminEmail?: string;
}

export default function AdminHeader({
  onLogout,
  adminName = "Admin",
  adminEmail = "admin@nimonspedia.com",
}: AdminHeaderProps) {
  return (
    <header className="admin-header">
      <div className="admin-header-left">
        <h1 className="admin-logo">Nimonspedia Admin</h1>
      </div>

      <div className="admin-header-right">
        <div className="admin-info">
          <span className="admin-name">{adminName}</span>
          <span className="admin-email">{adminEmail}</span>
        </div>
        <button className="btn btn-logout" onClick={onLogout}>
          Logout
        </button>
      </div>
    </header>
  );
}
