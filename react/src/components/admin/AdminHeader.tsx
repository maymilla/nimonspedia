import "../../styles/admin-header.css"

interface AdminHeaderProps {
  onLogout: () => void
}

export default function AdminHeader({ onLogout }: AdminHeaderProps) {
  return (
    <header className="admin-header">
      <div className="admin-header-left">
        <h1 className="admin-logo">Nimonspedia Admin</h1>
      </div>

      <div className="admin-header-right">
        <button className="btn btn-logout" onClick={onLogout}>
          Logout
        </button>
      </div>
    </header>
  )
}
