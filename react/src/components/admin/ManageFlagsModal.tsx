import { useState } from "react";
import "../../styles/manage-flags-modal.css";
import type { User, UserFlags } from "../../types/User";
import api from "../../services/api";

interface ManageFlagsModalProps {
  user: User;
  onClose: () => void;
  onSave: (
    userId: number,
    flags: UserFlags,
    reasons: Record<string, string>
  ) => void;
}

interface ErrorsMap {
  [key: string]: string | undefined;
}

export default function ManageFlagsModal({
  user,
  onClose,
  onSave,
}: ManageFlagsModalProps) {
  // Initialize flags from database data
  // Database returns flags as { checkout_enabled: boolean, chat_enabled: boolean, auction_enabled: boolean }
  const userFlags = (user.flags as any) || {};

  const defaultFlags: UserFlags = {
    checkout: userFlags.checkout_enabled !== false,
    chat: userFlags.chat_enabled !== false,
    auction: userFlags.auction_enabled !== false,
  };

  const [flags, setFlags] = useState<UserFlags>(defaultFlags);
  const [reasons, setReasons] = useState<Record<string, string>>({
    checkout: "",
    chat: "",
    auction: "",
  });
  const [showConfirm, setShowConfirm] = useState(false);
  const [errors, setErrors] = useState<ErrorsMap>({});

  const flagOptions = [
    { key: "checkout", label: "Checkout" },
    { key: "chat", label: "Chat" },
    { key: "auction", label: "Auction" },
  ] as const;

  const handleFlagChange = (key: keyof UserFlags) => {
    setFlags((prev) => ({
      ...prev,
      [key]: !prev[key],
    }));
  };

  const handleReasonChange = (key: string, value: string) => {
    setReasons((prev) => ({
      ...prev,
      [key]: value,
    }));
  };

  const validateForm = () => {
    const newErrors: ErrorsMap = {};

    flagOptions.forEach(({ key }) => {
      if (!flags[key] && reasons[key].length < 10) {
        newErrors[key] =
          "Alasan harus minimal 10 karakter jika flag dinonaktifkan";
      }
    });

    setErrors(newErrors);
    return Object.keys(newErrors).length === 0;
  };

  const handleSave = () => {
    if (validateForm()) {
      setShowConfirm(true);
    }
  };

  const handleConfirm = async () => {
    try {
      await api.put(`/node/admin/users/${user.id}/features`, {
        checkout: flags.checkout || false,
        chat: flags.chat || false,
        auction: flags.auction || false,
        reasons,
      });
      onSave(user.id, flags, reasons);
    } catch (error: any) {
      const errorMessage =
        error.response?.data?.error || "Gagal memperbarui flags";
      alert(errorMessage);
    }
  };

  return (
    <>
      <div className="modal-overlay" onClick={onClose} />

      <div className="modal-content">
        <div className="modal-header">
          <h2>Kelola Flags - {user.name}</h2>
          <button className="btn-close" onClick={onClose}>
            ×
          </button>
        </div>

        <div className="modal-body">
          {flagOptions.map(({ key, label }) => (
            <div key={key} className="flag-item">
              <div className="flag-header">
                <label className="flag-checkbox">
                  <input
                    type="checkbox"
                    checked={flags[key] || false}
                    onChange={() => handleFlagChange(key)}
                  />
                  <span
                    className={`flag-status ${
                      flags[key] ? "enabled" : "disabled"
                    }`}
                  >
                    {label} - {flags[key] ? "✓ Aktif" : "✗ Nonaktif"}
                  </span>
                </label>
              </div>

              {!flags[key] && (
                <div className="flag-reason">
                  <textarea
                    placeholder={`Alasan menonaktifkan ${label}...`}
                    value={reasons[key]}
                    onChange={(e) => handleReasonChange(key, e.target.value)}
                    className="reason-input"
                  />
                  {errors[key] && (
                    <span className="error-text">{errors[key]}</span>
                  )}
                </div>
              )}
            </div>
          ))}
        </div>

        <div className="modal-footer">
          <button className="btn btn-secondary" onClick={onClose}>
            Batal
          </button>
          <button className="btn-flags-change" onClick={handleSave}>
            Simpan
          </button>
        </div>
      </div>

      {showConfirm && (
        <ConfirmModal
          message="Yakin ingin menyimpan perubahan flags ini?"
          onConfirm={handleConfirm}
          onCancel={() => setShowConfirm(false)}
        />
      )}
    </>
  );
}

interface ConfirmModalProps {
  message: string;
  onConfirm: () => void;
  onCancel: () => void;
}

function ConfirmModal({ message, onConfirm, onCancel }: ConfirmModalProps) {
  return (
    <>
      <div className="modal-overlay" onClick={onCancel} />
      <div className="confirm-modal">
        <p>{message}</p>
        <div className="confirm-buttons">
          <button className="btn btn-secondary" onClick={onCancel}>
            Batal
          </button>
          <button className="btn-flags-change" onClick={onConfirm}>
            Konfirmasi
          </button>
        </div>
      </div>
    </>
  );
}
