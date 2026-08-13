export interface Category {
    id: number;
    name: string;
    slug: string;
    icon: string;
    description: string;
}

export type ProductStatus = 'published' | 'inactive';

export interface Product {
    id: number;
    name: string;
    slug: string;
    description: string;
    price: number;
    stock: number;
    categorySlug: string;
    categoryName: string;
    seller: string;
    location: string;
    imageUrl: string | null;
    featured: boolean;
    status: ProductStatus;
}

export interface CartItem {
    product: Product;
    quantity: number;
}
