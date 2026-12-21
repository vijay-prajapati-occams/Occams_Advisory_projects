export async function submitMailRequest(url, options = {}, timeoutMs = 15000) {
    const controller = new AbortController();
    const timeoutId = setTimeout(() => controller.abort(), timeoutMs);

    try {
        return await fetch(url, {
            ...options,
            signal: controller.signal,
        });
    } catch (error) {
        if (error.name === "AbortError") {
            throw new Error("Mail service timed out. Please try again in a moment.");
        }

        throw error;
    } finally {
        clearTimeout(timeoutId);
    }
}
