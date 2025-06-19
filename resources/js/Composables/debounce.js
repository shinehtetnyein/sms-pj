export function debounce(fn) {
    let timeout;

    return (...args) => {
        clearTimeout(timeout)
        timeout = setTimeout(() => fn(...args), 300)
    }
}
