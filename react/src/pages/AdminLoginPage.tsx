import { useState } from "react";
import api from "../services/api";
import { useNavigate } from "react-router-dom";
import "../styles/auth.css";

export default function AdminLoginPage() {
  const [email, setEmail] = useState("");
  const [password, setPassword] = useState("");
  const [error, setError] = useState("");
  const [loading, setLoading] = useState(false);
  const navigate = useNavigate();

  const handleLogin = async (e: React.FormEvent) => {
    e.preventDefault();
    setError("");
    setLoading(true);

    try {
      const response = await api.admin.login(email, password);
      if (response.data.token) {
        localStorage.setItem("adminToken", response.data.token);
        navigate("/admin/dashboard");
      }
      console.log("Response data:", response.data);
    } catch (err: any) {
      setError(err.response?.data?.error || "Login failed");
    } finally {
      setLoading(false);
    }
  };

  // return (
  //   <div className="admin-login-page">
  //     <h1>Admin Login</h1>
  //     <form onSubmit={handleLogin}>
  //       <div>
  //         <label>Email:</label>
  //         <input
  //           type="email"
  //           value={email}
  //           onChange={(e) => setEmail(e.target.value)}
  //           required
  //         />
  //       </div>
  //       <div>
  //         <label>Password:</label>
  //         <input
  //           type="password"
  //           value={password}
  //           onChange={(e) => setPassword(e.target.value)}
  //           required
  //         />
  //       </div>
  //       {error && <p className="error">{error}</p>}
  //       <button type="submit">Login</button>
  //     </form>
  //   </div>
  // );

  return (
    <div className="auth-container">
      <a href="/" className="auth-logo">
        <span>Nimonspedia</span>
      </a>

      {error && (
        <div className="auth-error">
          <p>{error}</p>
        </div>
      )}

      <form onSubmit={handleLogin} className="auth-card">
        <p className="auth-subtitle">Masuk ke Nimonspedia</p>

        <ul className="auth-input-list">
          {/* <li className="auth-input-item">
            <input
              className="auth-input"
              type="text"
              name="username"
              placeholder="Username"
              value={formData.username}
              onChange={handleChange}
              required
            />
          </li> */}

          <li className="auth-input-item">
            <input
              className="auth-input"
              type="email"
              name="email"
              placeholder="Email"
              value={email}
              onChange={(e) => setEmail(e.target.value)}
              required
            />
          </li>

          <li className="auth-input-item">
            <input
              className="auth-input"
              type="password"
              name="password"
              placeholder="Password"
              value={password}
              onChange={(e) => setPassword(e.target.value)}
              required
            />
          </li>
        </ul>

        <button type="submit" className="btn btn-primary" disabled={loading}>
          {loading ? "Loading..." : "Login"}
        </button>
      </form>

      <p className="auth-link">
        Bukan admin? <a href="/login">Login sebagai user</a>
      </p>
    </div>
  );
}
