export interface FlashProps {
    success: string | null;
    error: string | null;
}

export interface PortfolioOwner {
    name: string;
    role: string;
    location: string;
    timezone: string;
    email: string;
    phone: string;
}

export interface PortfolioEducation {
    degree: string;
    institution: string;
    status: string;
    expected_graduation: string;
}

export interface PortfolioVenture {
    role: string;
    organization: string;
}

export interface PortfolioCapabilities {
    core: string[];
    additional: string[];
    growing_interests: string[];
}

export interface SocialProfile {
    label: string;
    handle: string;
    url: string | null;
}

export type SocialPlatform = 'github' | 'telegram' | 'tiktok' | 'linkedin';

export interface PortfolioImages {
    portrait: string;
    workspace: string;
    blazeLogo: string;
}

export interface PortfolioSharedData {
    owner: PortfolioOwner;
    education: PortfolioEducation;
    venture: PortfolioVenture;
    capabilities: PortfolioCapabilities;
    socials: Record<SocialPlatform, SocialProfile>;
    hasProjects: boolean;
    cvUrl: string | null;
    images: PortfolioImages;
}

export interface ProjectSummary {
    slug: string;
    title: string;
    summary: string;
    context: string | null;
    year: number | null;
    layer_focus: string | null;
    stack: string[];
    repo_url: string | null;
    live_url: string | null;
    image_path: string | null;
    featured: boolean;
}

export interface ProjectCaseStudy extends ProjectSummary {
    problem: string | null;
    architecture: string | null;
    challenge: string | null;
    outcome: string | null;
}

export interface SharedPageProps {
    appName: string;
    flash: FlashProps;
    portfolio: PortfolioSharedData;
    [key: string]: unknown;
}
