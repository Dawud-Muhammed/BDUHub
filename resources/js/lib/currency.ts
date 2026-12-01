let readRequestCurrency: (() => string | undefined) | undefined;

export function setServerCurrencyReader(reader: () => string | undefined): void {
    readRequestCurrency = reader;
}

export function campusCurrency(): string {
    if (typeof document === "undefined") return readRequestCurrency?.() || "ETB";
    return document.querySelector<HTMLMetaElement>('meta[name="currency"]')?.content || "ETB";
}

export function currencyLabel(currency = campusCurrency()): string {
    return new Intl.NumberFormat("en", { style: "currency", currency })
        .formatToParts(0).find((part) => part.type === "currency")?.value ?? currency;
}
