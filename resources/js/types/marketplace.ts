export interface Category {
    id: number;
    name: string;
    slug: string;
    icon: string;
    description: string;
    position?: number;
    isActive?: boolean;
    productsCount?: number;
    trashed?: boolean;
}

export type ProductStatus = 'draft' | 'published' | 'inactive';

export interface Product {
    id: number;
    name: string;
    slug: string;
    description: string;
    price: number;
    stock: number;
    categorySlug: string;
    categoryName: string;
    categoryId?: number;
    seller: string;
    sellerId?: number;
    location: string;
    imageUrl: string | null;
    imageUrls?: string[];
    viewsCount: number;
    salesCount: number;
    popular: boolean;
    trashed?: boolean;
    status: ProductStatus;
}

export interface CartItem {
    id?: number;
    product: Product;
    quantity: number;
}

export interface PaginationLink {
    url: string | null;
    label: string;
    active: boolean;
}

export interface Paginated<T> {
    data: T[];
    links: PaginationLink[];
    meta: {
        current_page: number;
        last_page: number;
        total: number;
    };
}

export interface AuthUser {
    id: number;
    name: string;
    email: string;
    role: 'buyer' | 'seller' | 'admin';
}

export interface SharedPageProps {
    auth: {
        user: AuthUser | null;
        cartCount: number;
        notifications: Array<{ id: string; title: string; message: string; url: string | null; createdAt: string }>;
    };
    flash: { success: string | null; warning: string | null; error: string | null };
    errors: Record<string, string>;
    [key: string]: unknown;
}

export interface OrderSummary {
    id: number;
    orderNumber: string;
    buyer: string;
    status: string;
    statusLabel: string;
    subtotal: number;
    shippingCost: number;
    total: number;
    currency: string;
    placedAt: string;
    placedAgo: string;
    items?: Array<{ id: number; productName: string; productSlug: string | null; imageUrl: string | null; quantity: number; unitPrice: number; subtotal: number }>;
    address?: { recipientName: string; phone: string; street: string; exteriorNumber: string; interiorNumber: string | null; neighborhood: string; postalCode: string; municipality: string; state: string; country: string };
}
