import { useState, useEffect } from "react";
import { useNavigate } from "react-router-dom";
import { useApiCall } from "../hooks/useApiCall";
import { useDebounce } from "../hooks/useDebounce";
import { useToast, ToastContainer } from "../components/Toast";
import type { User } from "../types/User";
// import type { User, UserFlags } from "../types/User"
import AdminHeader from "../components/admin/AdminHeader";
import UserTable from "../components/admin/UserTable";
import ManageFlagsModal from "../components/admin/ManageFlagsModal";
import GlobalFlagsSection from "../components/admin/GlobalFlagsSection";
import "../styles/admin-dashboard.css";
import api from "../services/api";

// -------------------- Types --------------------

export interface GlobalFlags {
  auctionEnabled: boolean;
  chatEnabled: boolean;
  checkoutEnabled: boolean;
}

// ------------------------------------------------

export default function AdminDashboardPage() {
  const navigate = useNavigate();
  const { loading } = useApiCall();
  const { toasts, showToast } = useToast();

  // const [adminInfo, setAdminInfo] = useState<{ name: string; email: string } | null>(null)
  const [users, setUsers] = useState<User[]>([]);
  // const [allUsers, setAllUsers] = useState<User[]>([]);
  const [searchTerm, setSearchTerm] = useState("");
  const [roleFilter, setRoleFilter] = useState<"all" | "BUYER" | "SELLER">(
    "all"
  );
  const [currentPage, setCurrentPage] = useState(1);
  const [totalUsers, setTotalUsers] = useState(0);
  const [selectedUser, setSelectedUser] = useState<User | null>(null);
  const [globalFlags, setGlobalFlags] = useState<GlobalFlags | undefined>(
    undefined
  );

  const debouncedSearch = useDebounce(searchTerm, 300);

  // ----------- Check auth (optional) -----------
  useEffect(() => {
    // const token = localStorage.getItem("token")
    // if (!token) {
    //   navigate("/admin/login")
    //   return
    // }
    // fetchAdminInfo()
  }, [navigate]);

  // Fetch users when search or page changes
  useEffect(() => {
    fetchUsers();
  }, [debouncedSearch, currentPage, roleFilter]);

  // Fetch global flags
  useEffect(() => {
    fetchGlobalFlags();
  }, []);

  const fetchUsers = async () => {
    try {
      const res = await api.get<User[]>("/node/admin/users");
      const allData = res.data;

      // Store all users for filtering
      // setAllUsers(allData);

      // Apply search and role filters
      const filtered = allData.filter((u) => {
        const matchesSearch =
          u.name.toLowerCase().includes(debouncedSearch.toLowerCase()) ||
          u.email.toLowerCase().includes(debouncedSearch.toLowerCase());

        const matchesRole = roleFilter === "all" || u.role === roleFilter;

        return matchesSearch && matchesRole;
      });

      setUsers(filtered);
      setTotalUsers(filtered.length);
    } catch {
      showToast("Gagal memuat data user", "error");
    }
  };

  const fetchGlobalFlags = async () => {
    try {
      const res = await api.get<GlobalFlags>("/node/admin/features/global");
      setGlobalFlags(res.data);
    } catch {
      showToast("Gagal memuat global flags", "error");
    }
  };

  const handleLogout = () => {
    localStorage.removeItem("token");
    navigate("/admin/login");
  };

  const handleUpdateUserFlags = async (
    userId: number,
    flags: any,
    reasons: Record<string, string>
  ) => {
    try {
      await api.put(`/node/admin/users/${userId}/features`, {
        checkout: flags.checkout || false,
        chat: flags.chat || false,
        auction: flags.auction || false,
        reasons,
      });
      showToast("Flag user berhasil diperbarui", "success");
      setSelectedUser(null);
      fetchUsers();
    } catch (error: any) {
      const errorMessage =
        error.response?.data?.error || "Gagal memperbarui flag user";
      showToast(errorMessage, "error");
    }
  };

  const handleUpdateGlobalFlags = async (
    flags: GlobalFlags,
    reasons: Record<string, string>
  ) => {
    try {
      await api.put("/node/admin/features/global", {
        auctionEnabled: flags.auctionEnabled,
        chatEnabled: flags.chatEnabled,
        checkoutEnabled: flags.checkoutEnabled,
        reasons,
      });
      setGlobalFlags(flags);
      showToast("Global flags berhasil diperbarui", "success");
    } catch (error: any) {
      const errorMessage =
        error.response?.data?.error || "Gagal memperbarui global flags";
      showToast(errorMessage, "error");
    }
  };

  return (
    <div className="admin-dashboard">
      <AdminHeader onLogout={handleLogout} />

      <main className="admin-main">
        <div className="admin-container">
          {/* Search Bar and Filter */}
          <div className="admin-search-section">
            <input
              type="text"
              placeholder="Cari user berdasarkan nama atau email..."
              className="admin-search-input"
              value={searchTerm}
              onChange={(e) => {
                setSearchTerm(e.target.value);
                setCurrentPage(1);
              }}
            />

            {/* Role Filter Dropdown */}
            <select
              className="admin-filter-select"
              value={roleFilter}
              onChange={(e) => {
                setRoleFilter(e.target.value as "all" | "BUYER" | "SELLER");
                setCurrentPage(1);
              }}
            >
              <option value="all">Semua Role</option>
              <option value="BUYER">Buyer</option>
              <option value="SELLER">Seller</option>
            </select>
          </div>

          {/* User Table */}
          <UserTable
            users={users}
            loading={loading}
            currentPage={currentPage}
            totalUsers={totalUsers}
            onPageChange={setCurrentPage}
            onManageFlags={(user: User) => setSelectedUser(user)}
          />

          {/* Global Flags */}
          <GlobalFlagsSection
            flags={globalFlags}
            onUpdate={handleUpdateGlobalFlags}
          />
        </div>
      </main>

      {/* Manage Flags Modal */}
      {selectedUser && (
        <ManageFlagsModal
          user={selectedUser}
          onClose={() => setSelectedUser(null)}
          onSave={handleUpdateUserFlags}
        />
      )}

      {/* Toast */}
      <ToastContainer toasts={toasts} />
    </div>
  );
}
