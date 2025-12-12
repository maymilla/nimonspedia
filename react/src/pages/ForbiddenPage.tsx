import { useNavigate } from "react-router-dom";
import "../styles/auth.css";

export default function ForbiddenPage() {
  const navigate = useNavigate();

  return (
    <div
      className="auth-container"
      style={{ textAlign: "center", padding: "50px 20px" }}
    >
      <div className="auth-box">
        <h1 style={{ color: "#dc3545", fontSize: "72px", margin: "0" }}>403</h1>
        <h2 style={{ marginTop: "20px" }}>Akses Ditolak</h2>
        <p style={{ color: "#666", marginTop: "10px" }}>
          Anda tidak memiliki izin untuk mengakses halaman ini.
        </p>
        <p style={{ color: "#666", marginBottom: "30px" }}>
          Silakan login sebagai admin untuk melanjutkan.
        </p>
        <div style={{ display: "flex", gap: "10px", justifyContent: "center" }}>
          <button
            onClick={() => navigate("/admin/login")}
            className="btn-primary"
            style={{ padding: "10px 20px", cursor: "pointer" }}
          >
            Login sebagai Admin
          </button>
          <button
            onClick={() => navigate("/")}
            className="btn-secondary"
            style={{ padding: "10px 20px", cursor: "pointer" }}
          >
            Kembali ke Beranda
          </button>
        </div>
      </div>
    </div>
  );
}
