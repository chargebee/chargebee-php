<?php

namespace Chargebee\Resources\Citation;

class Citation  { 
    /**
    *
    * @var ?string $id
    */
    public ?string $id;
    
    /**
    *
    * @var ?string $param_name
    */
    public ?string $param_name;
    
    /**
    *
    * @var ?string $content
    */
    public ?string $content;
    
    /**
    *
    * @var ?string $author_name
    */
    public ?string $author_name;
    
    /**
    *
    * @var ?int $created_at
    */
    public ?int $created_at;
    
    /**
    *
    * @var ?\Chargebee\Resources\Citation\Enums\ConfidenceLevel $confidence_level
    */
    public ?\Chargebee\Resources\Citation\Enums\ConfidenceLevel $confidence_level;
    
    /**
    * @var array<string> $knownFields
    */
    protected static array $knownFields = [ "id" , "param_name" , "content" , "author_name" , "created_at"  ];

    /**
    * dynamic properties for resources
    * @var array<mixed> $_data;
    */
    protected $_data = [];

    private function __construct(
        ?string $id,
        ?string $param_name,
        ?string $content,
        ?string $author_name,
        ?int $created_at,
        ?\Chargebee\Resources\Citation\Enums\ConfidenceLevel $confidence_level,
    )
    { 
        $this->id = $id;
        $this->param_name = $param_name;
        $this->content = $content;
        $this->author_name = $author_name;
        $this->created_at = $created_at;  
        $this->confidence_level = $confidence_level; 
    }

    public static function from(array $resourceAttributes): self
    { 
        $returnData = new self( $resourceAttributes['id'] ?? null,
        $resourceAttributes['param_name'] ?? null,
        $resourceAttributes['content'] ?? null,
        $resourceAttributes['author_name'] ?? null,
        $resourceAttributes['created_at'] ?? null,
        
         
        isset($resourceAttributes['confidence_level']) ? \Chargebee\Resources\Citation\Enums\ConfidenceLevel::tryFromValue($resourceAttributes['confidence_level']) : null,
         
        );
       
        return $returnData;
    }

    public function toArray(): array
    {
        
        $data = array_filter(['id' => $this->id,
        'param_name' => $this->param_name,
        'content' => $this->content,
        'author_name' => $this->author_name,
        'created_at' => $this->created_at,
        
        'confidence_level' => $this->confidence_level?->value,
        
        ], function ($value) {
            return $value !== null;
        });

        
        

        
        return $data;
    }
}
?>