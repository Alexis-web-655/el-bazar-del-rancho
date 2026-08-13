const currencyFormatter = new Intl.NumberFormat('es-MX', {
    style: 'currency',
    currency: 'MXN',
    minimumFractionDigits: 2,
});

export function useCurrency() {
    const formatCurrency = (amount: number): string => currencyFormatter.format(amount);

    return { formatCurrency };
}
