export function calcIndex(currentPage, perPage) {
    return function calc(i){
        const startIndex = (currentPage.value - 1) * perPage.value + 1;
        return startIndex + i;
    };
}
