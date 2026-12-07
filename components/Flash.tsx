import Icon from "./Icon";

export default function Flash({ message, type = "info" }: { message?: string; type?: string }) {
  if (!message) return null;
  const safeType = ["success", "error", "info"].includes(type) ? type : "info";
  const iconName = safeType === "success" ? "check" : safeType === "error" ? "alert" : "info";
  return (
    <div className="flash-stack" role="status" aria-live="polite">
      <div className={`flash flash--${safeType}`}>
        <span className="flash__icon">
          <Icon name={iconName} />
        </span>
        <span>{message}</span>
        <button type="button" className="flash__close" aria-label="Tutup notifikasi">
          <Icon name="x" />
        </button>
      </div>
    </div>
  );
}
