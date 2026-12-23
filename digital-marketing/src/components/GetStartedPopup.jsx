"use client";

import { useEffect, useRef } from "react";

const WIDGET_SRC = "https://www.cdnstyles.com/static/snapshot_widget/v1/snapshot.widget.js";
const WIDGET_DATA =
  "eyJhcGlLZXkiOiJkZWY5MTk5Zi0wOThhLTRiMDctYmViYy01MGFkYjZjZWM0YzUiLCJiYWNrZ3JvdW5kQ29sb3IiOiIjRkZGRkZGIiwiYm9yZGVyQ29sb3IiOiIjRkZGRkZGIiwiYm9yZGVyUmFkaXVzIjowLCJidXR0b25Db2xvciI6IiMyMjIyMjIiLCJidXR0b25Gb250Q29sb3IiOiIjRkZGRkZGIiwiYnV0dG9uVGV4dCI6IkdldCBNeSBGcmVlIEFjY291bnQhIiwiY29uZmlybWF0aW9uQm9keVRleHQiOiJPbmNlIGl0J3MgcmVhZHksIHdlJ2xsIHNlbmQgYW4gZW1haWwgdG8gdGhlIGFkZHJlc3MgeW91IGhhdmUgcHJvdmlkZWQuIiwiY29uZmlybWF0aW9uVGl0bGVUZXh0IjoiV2UncmUgZ2VuZXJhdGluZyB5b3VyIGFjY291bnQhIiwiY29uc2VudEluZm9ybWF0aW9uVGV4dCI6IiIsImRhdGFQcm90ZWN0aW9uUG9saWN5VGV4dCI6IiIsImRyb3BTaGFkb3ciOnRydWUsImVtYWlsTm90aWZpY2F0aW9uQWdyZWVtZW50VGV4dCI6IiIsInBhcnRuZXJJZCI6IkZCS0wiLCJwcmltYXJ5Rm9udENvbG9yIjoiIzIyMjIyMiIsInNlY29uZGFyeUZvbnRDb2xvciI6IiM5QjlCOUIiLCJ0aXRsZVRleHQiOiJIb3cgaXMgbXkgYnVzaW5lc3MgcGVyZm9ybWluZyBvbmxpbmU/IiwidXJsIjoiaHR0cHM6Ly9zbmFwc2hvdC13aWRnZXQtcHJvZC5hcGlnYXRld2F5LmNvLyIsIndpZGdldElkIjoiU05BUFNIT1QtV0lER0VULWM3NDcwYjI3LTM3YmYtNDRiNS05N2ExLWQyMWJhNDM2OWFlMyIsIndpZHRoIjowfQ==";

const GetStartedPopup = ({ isOpen, onClose }) => {
  const widgetContainerRef = useRef(null);

  useEffect(() => {
    if (!isOpen || !widgetContainerRef.current) {
      return undefined;
    }

    const container = widgetContainerRef.current;
    container.innerHTML = "";

    const script = document.createElement("script");
    script.id = "__v_snapshot_widget";
    script.src = WIDGET_SRC;
    script.setAttribute("data", WIDGET_DATA);
    container.appendChild(script);

    return () => {
      container.innerHTML = "";
    };
  }, [isOpen]);

  useEffect(() => {
    if (!isOpen) {
      return undefined;
    }

    const previousOverflow = document.body.style.overflow;
    document.body.style.overflow = "hidden";

    const handleEscape = (event) => {
      if (event.key === "Escape") {
        onClose();
      }
    };

    window.addEventListener("keydown", handleEscape);

    return () => {
      document.body.style.overflow = previousOverflow;
      window.removeEventListener("keydown", handleEscape);
    };
  }, [isOpen, onClose]);

  if (!isOpen) {
    return null;
  }

  return (
    <div
      className="fixed inset-0 z-50 flex items-center justify-center bg-black/45 backdrop-blur-md px-4 py-6"
      onClick={onClose}
      role="presentation"
    >
      <div
        className="relative max-h-[70vh] w-[3xl] max-w-[90vw] overflow-auto rounded-[8px] bg-white p-5"
        onClick={(event) => event.stopPropagation()}
        role="dialog"
        aria-modal="true"
        aria-label="Free digital audit popup"
      >
        <button
          type="button"
          onClick={onClose}
          className="absolute right-3 top-1 text-[var(--primary)] text-[28px] leading-none"
          aria-label="Close popup"
        >
          ×
        </button>

        <div ref={widgetContainerRef} />
      </div>
    </div>
  );
};

export default GetStartedPopup;
