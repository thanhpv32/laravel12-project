<?php
namespace App;

class Consts
{
    const ORDER_DETAIL_STATUS = [
        'pending' => 'Chờ duyệt',
        'delivery' => 'Đang giao',
        'complete' => 'Hoàn thành',
        'reject' => 'Hủy đơn',
    ];
    // For delete some data
    const STATUS_DELETE = 'delete';

    const url_admin = 'http://vpnpharma.com/admin/';

    // Status for users
    const USER_STATUS = [
        'pending' => 'pending',
        'active' => 'active',
        'deactive' => 'deactive',
        'delete' => 'delete'
    ];

     // Kiểu tour
    const TOUR_TYPE = [
        0 => 'Sale on!',
        1 => 'Adventure Tour',
        2 => 'Family Tour',
        3 => 'Group Tour',
        4 => 'Solo Tour',

    ];

    // vị trí của tin
    const VISA_POSITION = [
        '0' => 'Tin thường',
        '1' => 'Tin nổi bật',
    ];

    // vị trí của tin
    const POST_POSITION = [
        '1' => 'Dịch vụ nổi bật',
        '2' => 'Dự án nổi bật',
    ];

    // vị trí của tin
    const POST_POSITION_SORT = [
        '2' => 'Đáng chú ý',
        '1' => 'Xu hướng'
    ];


    // Status for general
    const STATUS_COMMENT = [
        '0' => 'Chấp nhận',
        '1' => 'Chờ duyệt',
        '2' => 'Bị khóa'
    ];

    // Status for general
    const STATUS = [
        'active' => 'Hoạt động',
        'deactive' => 'Không HĐ'
    ];

    // Array taxonomy status
    const LIVE_STATUS = [
        'active' => 'Hoạt động',
        'deactive' => 'Không HĐ',
        'waiting' => 'Chờ duyệt',
    ];
    // Array taxonomy status
    const TAXONOMY_STATUS = [
        'active' => 'active',
        'deactive' => 'deactive',
        'choduyet' => 'choduyet',
        'waiting' => 'waiting',
        'lock' => 'lock',
        'tralai' => 'tralai'
    ];
    // Thể loại taxonomy
    const TAXONOMY = [
        'dich-vu' => 'Dịch vụ',
        'san-pham' => 'Danh mục Sản phẩm',
        'tin-tuc' => 'Trang tin tức',
        'gioi-thieu' => 'Tin giới thiệu',
    ];
    // Thể loại taxonomy
    const CATEGORY = [
        'dich-vu' => 'dich-vu',
        'tin-tuc' => 'tin-tuc',
        'san-pham' => 'san-pham',
        'gioi-thieu' => 'gioi-thieu',
    ];
    // Loại bài đăng
    const POST_TYPE = [
        'post' => 'post',
        'product' => 'product',
        'intro' => 'intro',
        'service' => 'service',
        'gallery' => 'gallery',
        'resource' => 'resource'
    ];
    // Mảng lưu trạng thái bài viết
    const POST_STATUS = [
        'active' => 'active',
        'deactive' => 'deactive',
        'pending' => 'pending',
        'waiting' => 'waiting',
        'lock' => 'lock',
        'rollback' => 'rollback',
        'draft' => 'draft',
        'delete' => 'delete',
    ];
    const ROUTE_PREFIX_TAXONOMY = [
        '' => 'deactive',
        'reporting' => 'reporting',
        'exchange' => 'exchange',
        'post_detail' => 'chi-tiet',
        'post_category' => 'danh-muc',
        'post_tag' => 'tag',
        'post_introduction' => 'introduction'
    ];

    const DEFAULT_PAGINATE_LIMIT = 30;
    const POST_PAGINATE_LIMIT = 30;
    const SERVICE_PAGINATE_LIMIT = 30;
    const DEFAULT_OTHER_LIMIT = 3;
    const DEPARTMENT_OTHER_LIMIT = 4;
    const DOCTOR_OTHER_LIMIT = 4;
    const DEFAULT_SIDEBAR_LIMIT = 5;
    const DEFAULT_RELATIVE_LIMIT = 5;

    const TITLE_BOOLEAN = [
        '1' => 'true',
        '0' => 'false'
    ];
    
    const STATUS_ROYALTIES =[
        0 => 'Chờ TT',
        1 => 'Đã TT'
    ];

    const MENU_TYPE = [
        'header' => 'Menu chính',
		'left' => 'Menu nổi bật (Trái - phải)',
        'footer' => 'Menu chân trang'
    ];

    const URI_TYPE = [
        'route' => 'Route name',
        'path' => 'Path',
        'url' => 'Url Customize',
    ];

    // Loại liên hệ
    const CONTACT_TYPE = [
        'contact' => 'contact',
        'faq' => 'faq',
        'newsletter' => 'newsletter',
        'advise' => 'advise',
        'call_request' => 'call_request'
    ];
    const CONTACT_STATUS = [
        'new' => 'new',
        'processing' => 'processing',
        'processed' => 'processed',
        'cancel' => 'cancel'
    ];
    // Type for order
    const ORDER_TYPE = [
        'product' => 'product',
        'service' => 'service',
    ];
    const ORDER_STATUS = [
        'pending' => 'Chờ duyệt',
        'delivery' => 'Đang giao',
        'complete' => 'Hoàn thành',
        'reject' => 'Hủy đơn',
    ];
    // Tạo danh sách chức năng định tuyến để gọi khi tạo trang trong admin -> người dùng có thể tùy chọn
    const ROUTE_NAME = [
        [
            "title" => "Home Page",
            "name" => "frontend.home",
            "template" => [
                [
                    "title" => "Home Primary",
                    "name" => "home.primary"
                ]
            ]
        ],
        [
            "title" => "Post Page",
            "name" => "frontend.cms.post",
            "template" => [
                [
                    "title" => "Post Default",
                    "name" => "post.default"
                ]
            ]
        ],
        [
            "title" => "Post Category Page",
            "name" => "frontend.cms.post_category",
            "template" => [
                [
                    "title" => "Post Category Default",
                    "name" => "post.category.default"
                ]
            ]
        ],
        [
            "title" => "Product Page",
            "name" => "frontend.cms.product",
            "template" => [
                [
                    "title" => "Product Default",
                    "name" => "product.default"
                ]
            ]
        ],
        [
            "title" => "Product Category Page",
            "name" => "frontend.cms.product_category",
            "template" => [
                [
                    "title" => "Product Category Default",
                    "name" => "product.category.default"
                ]
            ]
        ],
        [
            "title" => "Service Page",
            "name" => "frontend.cms.service",
            "template" => [
                [
                    "title" => "Service Default",
                    "name" => "service.default"
                ]
            ]
        ],
        [
            "title" => "Service Category Page",
            "name" => "frontend.cms.service_category",
            "template" => [
                [
                    "title" => "Service Category Default",
                    "name" => "service.category.default"
                ]
            ]
        ],
        [
            "title" => "Department Page",
            "name" => "frontend.cms.department",
            "template" => [
                [
                    "title" => "Department Default",
                    "name" => "department.default"
                ]
            ]
        ],
        [
            "title" => "Doctor List Page",
            "name" => "frontend.cms.doctor.list",
            "template" => [
                [
                    "title" => "Doctor List Default",
                    "name" => "doctor.default"
                ]
            ]
        ],
        [
            "title" => "Profile Page",
            "name" => "frontend.cms.user",
            "template" => [
                [
                    "title" => "Profile Default",
                    "name" => "user.index"
                ]
            ]
        ],
        [
            "title" => "Resource Page",
            "name" => "frontend.cms.resource",
            "template" => [
                [
                    "title" => "Resource Default",
                    "name" => "resource.default"
                ]
            ]
        ],
        [
            "title" => "Resource Category Page",
            "name" => "frontend.cms.resource_category",
            "template" => [
                [
                    "title" => "Resource Category Default",
                    "name" => "resource.category.default"
                ]
            ]
        ],
        [
            "title" => "Contact Page",
            "name" => "frontend.contact",
            "template" => [
                [
                    "title" => "Contact Page Default",
                    "name" => "contact.default"
                ]
            ]
        ],
        [
            "title" => "Cart Page",
            "name" => "frontend.order.cart",
            "template" => [
                [
                    "title" => "Cart Page Default",
                    "name" => "cart.default"
                ]
            ]
        ]
    ];

    
}
