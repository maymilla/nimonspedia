import { useEffect, useState } from "react";
import { useNavigate } from "react-router-dom";
import api from "../services/api";

interface FeatureFlagStatus {
  enabled: boolean;
  reason?: string;
  global?: boolean;
}

export const useFeatureFlag = (featureName: string) => {
  const navigate = useNavigate();
  const [featureStatus, setFeatureStatus] = useState<FeatureFlagStatus | null>(
    null
  );
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    const checkFeatureAccess = async () => {
      try {
        // Fetch feature flag status from PHP backend
        // PHP will check if user is logged in via session and return appropriate flags
        const flagResponse = await api.features.checkAccess(featureName);
        const flagData = flagResponse.data;

        if (!flagData.enabled) {
          // Feature is disabled, redirect to disabled page with reason
          navigate(
            `/feature-disabled?feature=${featureName}&reason=${encodeURIComponent(
              flagData.reason || ""
            )}&global=${flagData.global || false}`,
            {
              replace: true,
            }
          );
          return;
        }

        setFeatureStatus({
          enabled: flagData.enabled,
          reason: flagData.reason,
          global: flagData.global,
        });
      } catch (error) {
        console.error("Error checking feature access:", error);
        // On error, allow access (don't block)
        setFeatureStatus({ enabled: true });
      } finally {
        setLoading(false);
      }
    };

    checkFeatureAccess();
  }, [featureName, navigate]);

  return { featureStatus, loading };
};
