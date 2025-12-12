import { useSearchParams, useNavigate } from "react-router-dom";
import { useEffect } from "react";

export default function DisabledFeaturePage() {
  const [searchParams] = useSearchParams();
  const navigate = useNavigate();

  const featureName = searchParams.get("feature") || "unknown";
  const reason =
    searchParams.get("reason") || "Fitur ini sedang dinonaktifkan oleh admin.";
  const isGlobal = searchParams.get("global") === "true";

  // Friendly feature names
  const featureDisplayNames: Record<string, string> = {
    chat_enabled: "Chat",
    auction_enabled: "Lelang",
    checkout_enabled: "Checkout",
  };

  const displayName = featureDisplayNames[featureName] || featureName;

  useEffect(() => {
    // Optional: Log when feature disabled page is accessed
    console.log(
      `Feature disabled: ${featureName}, Reason: ${reason}, Global: ${isGlobal}`
    );
  }, [featureName, reason, isGlobal]);

  return (
    <div
      style={{
        display: "flex",
        alignItems: "center",
        justifyContent: "center",
        minHeight: "100vh",
        background: "linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%)",
        fontFamily: "Arial, sans-serif",
        padding: "20px",
      }}
    >
      <div
        style={{
          background: "white",
          borderRadius: "12px",
          padding: "40px",
          maxWidth: "500px",
          boxShadow: "0 10px 40px rgba(15, 118, 110, 0.15)",
          textAlign: "center",
        }}
      >
        <h1
          style={{
            fontSize: "48px",
            color: "#16a34a",
            margin: "0 0 20px 0",
          }}
        >
          ⚠️
        </h1>

        <h2
          style={{
            fontSize: "28px",
            color: "#1f2937",
            margin: "0 0 16px 0",
          }}
        >
          Fitur "{displayName}" Dinonaktifkan
        </h2>

        <div
          style={{
            background: "#ecfdf3",
            border: "1px solid #6ee7b7",
            borderRadius: "8px",
            padding: "16px",
            marginBottom: "24px",
            textAlign: "left",
          }}
        >
          <p
            style={{
              margin: "0",
              color: "#166534",
              fontSize: "14px",
              lineHeight: "1.6",
            }}
          >
            <strong>Alasan:</strong> {reason}
          </p>
          {isGlobal && (
            <p
              style={{
                margin: "8px 0 0 0",
                color: "#166534",
                fontSize: "12px",
                fontStyle: "italic",
              }}
            >
              (Diberlakukan untuk semua pengguna)
            </p>
          )}
        </div>

        <p
          style={{
            color: "#6b7280",
            fontSize: "16px",
            marginBottom: "32px",
            lineHeight: "1.6",
          }}
        >
          Fitur ini telah dinonaktifkan dan tidak dapat diakses saat ini.
          Silakan coba kembali nanti atau hubungi admin jika Anda memiliki
          pertanyaan.
        </p>

        <div
          style={{
            display: "flex",
            gap: "12px",
            justifyContent: "center",
          }}
        >
          <button
            onClick={() => navigate("/")}
            style={{
              padding: "12px 24px",
              background: "#10b981",
              color: "white",
              border: "none",
              borderRadius: "6px",
              cursor: "pointer",
              fontSize: "16px",
              fontWeight: "500",
              transition: "background 0.3s ease",
            }}
            onMouseEnter={(e) => (e.currentTarget.style.background = "#0f9f73")}
            onMouseLeave={(e) => (e.currentTarget.style.background = "#10b981")}
          >
            Kembali ke Beranda
          </button>
          <button
            onClick={() => navigate(-1)}
            style={{
              padding: "12px 24px",
              background: "#e5e7eb",
              color: "#374151",
              border: "none",
              borderRadius: "6px",
              cursor: "pointer",
              fontSize: "16px",
              fontWeight: "500",
              transition: "background 0.3s ease",
            }}
            onMouseEnter={(e) => (e.currentTarget.style.background = "#d1d5db")}
            onMouseLeave={(e) => (e.currentTarget.style.background = "#e5e7eb")}
          >
            Kembali
          </button>
        </div>
      </div>
    </div>
  );
}
