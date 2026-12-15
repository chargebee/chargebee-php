<?php

namespace Chargebee\Resources\Content;
use Chargebee\Resources\Addon\Addon;
use Chargebee\Resources\Address\Address;
use Chargebee\Resources\AdvanceInvoiceSchedule\AdvanceInvoiceSchedule;
use Chargebee\Resources\Alert\Alert;
use Chargebee\Resources\AlertStatus\AlertStatus;
use Chargebee\Resources\AllowedValue\AllowedValue;
use Chargebee\Resources\Applicability\Applicability;
use Chargebee\Resources\AppliedRule\AppliedRule;
use Chargebee\Resources\ApplyRule\ApplyRule;
use Chargebee\Resources\AsyncResponse\AsyncResponse;
use Chargebee\Resources\AsyncResponseList\AsyncResponseList;
use Chargebee\Resources\AttachedItem\AttachedItem;
use Chargebee\Resources\Attribute\Attribute;
use Chargebee\Resources\BillingConfiguration\BillingConfiguration;
use Chargebee\Resources\BillingLineItem\BillingLineItem;
use Chargebee\Resources\BillingMetadata\BillingMetadata;
use Chargebee\Resources\Brand\Brand;
use Chargebee\Resources\BusinessEntity\BusinessEntity;
use Chargebee\Resources\BusinessEntityTransfer\BusinessEntityTransfer;
use Chargebee\Resources\BusinessRule\BusinessRule;
use Chargebee\Resources\BusinessRuleset\BusinessRuleset;
use Chargebee\Resources\BusinessRulesetRule\BusinessRulesetRule;
use Chargebee\Resources\Card\Card;
use Chargebee\Resources\Citation\Citation;
use Chargebee\Resources\CollectionsDispute\CollectionsDispute;
use Chargebee\Resources\CollectionsPaymentPromise\CollectionsPaymentPromise;
use Chargebee\Resources\CollectionsReminderSequence\CollectionsReminderSequence;
use Chargebee\Resources\ColumnDefinition\ColumnDefinition;
use Chargebee\Resources\Comment\Comment;
use Chargebee\Resources\Configuration\Configuration;
use Chargebee\Resources\Contact\Contact;
use Chargebee\Resources\ContractTerm\ContractTerm;
use Chargebee\Resources\Coupon\Coupon;
use Chargebee\Resources\CouponCode\CouponCode;
use Chargebee\Resources\CouponSet\CouponSet;
use Chargebee\Resources\CpqQuoteSignature\CpqQuoteSignature;
use Chargebee\Resources\CreditNote\CreditNote;
use Chargebee\Resources\CreditNoteEstimate\CreditNoteEstimate;
use Chargebee\Resources\CreditRate\CreditRate;
use Chargebee\Resources\CreditRateOverride\CreditRateOverride;
use Chargebee\Resources\CreditUnit\CreditUnit;
use Chargebee\Resources\CriteriaSchema\CriteriaSchema;
use Chargebee\Resources\CriteriaValueSchema\CriteriaValueSchema;
use Chargebee\Resources\Currency\Currency;
use Chargebee\Resources\CustomData\CustomData;
use Chargebee\Resources\CustomDataSchema\CustomDataSchema;
use Chargebee\Resources\Customer\Customer;
use Chargebee\Resources\CustomerEntitlement\CustomerEntitlement;
use Chargebee\Resources\DifferentialPrice\DifferentialPrice;
use Chargebee\Resources\Discount\Discount;
use Chargebee\Resources\Dispute\Dispute;
use Chargebee\Resources\Download\Download;
use Chargebee\Resources\DraftRequest\DraftRequest;
use Chargebee\Resources\Einvoice\Einvoice;
use Chargebee\Resources\EmailAttachment\EmailAttachment;
use Chargebee\Resources\EmailConversation\EmailConversation;
use Chargebee\Resources\EmailLog\EmailLog;
use Chargebee\Resources\EmailMessage\EmailMessage;
use Chargebee\Resources\Entitlement\Entitlement;
use Chargebee\Resources\EntitlementOverride\EntitlementOverride;
use Chargebee\Resources\Estimate\Estimate;
use Chargebee\Resources\Event\Event;
use Chargebee\Resources\Execution\Execution;
use Chargebee\Resources\Export\Export;
use Chargebee\Resources\Feature\Feature;
use Chargebee\Resources\FilterCondition\FilterCondition;
use Chargebee\Resources\GatewayErrorDetail\GatewayErrorDetail;
use Chargebee\Resources\GatewayPaymentMethodToken\GatewayPaymentMethodToken;
use Chargebee\Resources\GatewayRequestLog\GatewayRequestLog;
use Chargebee\Resources\GatewayWebhookLog\GatewayWebhookLog;
use Chargebee\Resources\Gift\Gift;
use Chargebee\Resources\GrantBlock\GrantBlock;
use Chargebee\Resources\GroupByAttribute\GroupByAttribute;
use Chargebee\Resources\GroupByRecommendation\GroupByRecommendation;
use Chargebee\Resources\Hierarchy\Hierarchy;
use Chargebee\Resources\HostedPage\HostedPage;
use Chargebee\Resources\ImpactedCustomer\ImpactedCustomer;
use Chargebee\Resources\ImpactedItem\ImpactedItem;
use Chargebee\Resources\ImpactedItemPrice\ImpactedItemPrice;
use Chargebee\Resources\ImpactedSubscription\ImpactedSubscription;
use Chargebee\Resources\InAppSubscription\InAppSubscription;
use Chargebee\Resources\Invoice\Invoice;
use Chargebee\Resources\InvoiceEstimate\InvoiceEstimate;
use Chargebee\Resources\InvoiceRetryContext\InvoiceRetryContext;
use Chargebee\Resources\Item\Item;
use Chargebee\Resources\ItemEntitlement\ItemEntitlement;
use Chargebee\Resources\ItemFamily\ItemFamily;
use Chargebee\Resources\ItemPrice\ItemPrice;
use Chargebee\Resources\LedgerAccountBalance\LedgerAccountBalance;
use Chargebee\Resources\LedgerEntry\LedgerEntry;
use Chargebee\Resources\LedgerOperation\LedgerOperation;
use Chargebee\Resources\Metadata\Metadata;
use Chargebee\Resources\Meter\Meter;
use Chargebee\Resources\MeterConfiguration\MeterConfiguration;
use Chargebee\Resources\MeteredFeature\MeteredFeature;
use Chargebee\Resources\NonSubscription\NonSubscription;
use Chargebee\Resources\OfferEvent\OfferEvent;
use Chargebee\Resources\OfferFulfillment\OfferFulfillment;
use Chargebee\Resources\OmnichannelOneTimeOrder\OmnichannelOneTimeOrder;
use Chargebee\Resources\OmnichannelOneTimeOrderItem\OmnichannelOneTimeOrderItem;
use Chargebee\Resources\OmnichannelSubscription\OmnichannelSubscription;
use Chargebee\Resources\OmnichannelSubscriptionItem\OmnichannelSubscriptionItem;
use Chargebee\Resources\OmnichannelSubscriptionItemMetric\OmnichannelSubscriptionItemMetric;
use Chargebee\Resources\OmnichannelSubscriptionItemOffer\OmnichannelSubscriptionItemOffer;
use Chargebee\Resources\OmnichannelSubscriptionItemScheduledChange\OmnichannelSubscriptionItemScheduledChange;
use Chargebee\Resources\OmnichannelTransaction\OmnichannelTransaction;
use Chargebee\Resources\Order\Order;
use Chargebee\Resources\OrganizationDetail\OrganizationDetail;
use Chargebee\Resources\PaymentIntent\PaymentIntent;
use Chargebee\Resources\PaymentReferenceNumber\PaymentReferenceNumber;
use Chargebee\Resources\PaymentSchedule\PaymentSchedule;
use Chargebee\Resources\PaymentScheduleEstimate\PaymentScheduleEstimate;
use Chargebee\Resources\PaymentScheduleScheme\PaymentScheduleScheme;
use Chargebee\Resources\PaymentSource\PaymentSource;
use Chargebee\Resources\PaymentVoucher\PaymentVoucher;
use Chargebee\Resources\PersonalizedOffer\PersonalizedOffer;
use Chargebee\Resources\Plan\Plan;
use Chargebee\Resources\PortalSession\PortalSession;
use Chargebee\Resources\Preference\Preference;
use Chargebee\Resources\PreferenceDefinition\PreferenceDefinition;
use Chargebee\Resources\PreferenceVariant\PreferenceVariant;
use Chargebee\Resources\PriceRamp\PriceRamp;
use Chargebee\Resources\PriceVariant\PriceVariant;
use Chargebee\Resources\PricingPageSession\PricingPageSession;
use Chargebee\Resources\PrivateNote\PrivateNote;
use Chargebee\Resources\PromotionalCredit\PromotionalCredit;
use Chargebee\Resources\PromotionalGrant\PromotionalGrant;
use Chargebee\Resources\Purchase\Purchase;
use Chargebee\Resources\Quote\Quote;
use Chargebee\Resources\QuoteEntitlement\QuoteEntitlement;
use Chargebee\Resources\QuoteLineGroup\QuoteLineGroup;
use Chargebee\Resources\QuotedCharge\QuotedCharge;
use Chargebee\Resources\QuotedDeltaRamp\QuotedDeltaRamp;
use Chargebee\Resources\QuotedRamp\QuotedRamp;
use Chargebee\Resources\QuotedSubscription\QuotedSubscription;
use Chargebee\Resources\Ramp\Ramp;
use Chargebee\Resources\RampInterval\RampInterval;
use Chargebee\Resources\RecordedPurchase\RecordedPurchase;
use Chargebee\Resources\ResourceMigration\ResourceMigration;
use Chargebee\Resources\RetrySegment\RetrySegment;
use Chargebee\Resources\Rule\Rule;
use Chargebee\Resources\SiteMigrationDetail\SiteMigrationDetail;
use Chargebee\Resources\Subscription\Subscription;
use Chargebee\Resources\SubscriptionCreditRate\SubscriptionCreditRate;
use Chargebee\Resources\SubscriptionEntitlement\SubscriptionEntitlement;
use Chargebee\Resources\SubscriptionEntitlementsCreatedDetail\SubscriptionEntitlementsCreatedDetail;
use Chargebee\Resources\SubscriptionEntitlementsUpdatedDetail\SubscriptionEntitlementsUpdatedDetail;
use Chargebee\Resources\SubscriptionEstimate\SubscriptionEstimate;
use Chargebee\Resources\TaxWithheld\TaxWithheld;
use Chargebee\Resources\ThirdPartyPaymentMethod\ThirdPartyPaymentMethod;
use Chargebee\Resources\TimeMachine\TimeMachine;
use Chargebee\Resources\Token\Token;
use Chargebee\Resources\Transaction\Transaction;
use Chargebee\Resources\UnbilledCharge\UnbilledCharge;
use Chargebee\Resources\Usage\Usage;
use Chargebee\Resources\UsageCharge\UsageCharge;
use Chargebee\Resources\UsageEvent\UsageEvent;
use Chargebee\Resources\UsageFile\UsageFile;
use Chargebee\Resources\UsageSummary\UsageSummary;
use Chargebee\Resources\ValueSchema\ValueSchema;
use Chargebee\Resources\VaultedPaymentMethod\VaultedPaymentMethod;
use Chargebee\Resources\VirtualBankAccount\VirtualBankAccount;
use Chargebee\Resources\WebhookEndpoint\WebhookEndpoint;

class Content  { 
    /**
    *
    * @var ?Addon $addon
    */
    public ?Addon $addon;
    
    /**
    *
    * @var ?Address $address
    */
    public ?Address $address;
    
    /**
    *
    * @var ?AdvanceInvoiceSchedule $advanceinvoiceschedule
    */
    public ?AdvanceInvoiceSchedule $advanceinvoiceschedule;
    
    /**
    *
    * @var ?Alert $alert
    */
    public ?Alert $alert;
    
    /**
    *
    * @var ?AlertStatus $alertstatus
    */
    public ?AlertStatus $alertstatus;
    
    /**
    *
    * @var ?AllowedValue $allowedvalue
    */
    public ?AllowedValue $allowedvalue;
    
    /**
    *
    * @var ?Applicability $applicability
    */
    public ?Applicability $applicability;
    
    /**
    *
    * @var ?AppliedRule $appliedrule
    */
    public ?AppliedRule $appliedrule;
    
    /**
    *
    * @var ?ApplyRule $applyrule
    */
    public ?ApplyRule $applyrule;
    
    /**
    *
    * @var ?AsyncResponse $asyncresponse
    */
    public ?AsyncResponse $asyncresponse;
    
    /**
    *
    * @var ?AsyncResponseList $asyncresponselist
    */
    public ?AsyncResponseList $asyncresponselist;
    
    /**
    *
    * @var ?AttachedItem $attacheditem
    */
    public ?AttachedItem $attacheditem;
    
    /**
    *
    * @var ?Attribute $attribute
    */
    public ?Attribute $attribute;
    
    /**
    *
    * @var ?BillingConfiguration $billingconfiguration
    */
    public ?BillingConfiguration $billingconfiguration;
    
    /**
    *
    * @var ?BillingLineItem $billinglineitem
    */
    public ?BillingLineItem $billinglineitem;
    
    /**
    *
    * @var ?BillingMetadata $billingmetadata
    */
    public ?BillingMetadata $billingmetadata;
    
    /**
    *
    * @var ?Brand $brand
    */
    public ?Brand $brand;
    
    /**
    *
    * @var ?BusinessEntity $businessentity
    */
    public ?BusinessEntity $businessentity;
    
    /**
    *
    * @var ?BusinessEntityTransfer $businessentitytransfer
    */
    public ?BusinessEntityTransfer $businessentitytransfer;
    
    /**
    *
    * @var ?BusinessRule $businessrule
    */
    public ?BusinessRule $businessrule;
    
    /**
    *
    * @var ?BusinessRuleset $businessruleset
    */
    public ?BusinessRuleset $businessruleset;
    
    /**
    *
    * @var ?BusinessRulesetRule $businessrulesetrule
    */
    public ?BusinessRulesetRule $businessrulesetrule;
    
    /**
    *
    * @var ?Card $card
    */
    public ?Card $card;
    
    /**
    *
    * @var ?Citation $citation
    */
    public ?Citation $citation;
    
    /**
    *
    * @var ?CollectionsDispute $collectionsdispute
    */
    public ?CollectionsDispute $collectionsdispute;
    
    /**
    *
    * @var ?CollectionsPaymentPromise $collectionspaymentpromise
    */
    public ?CollectionsPaymentPromise $collectionspaymentpromise;
    
    /**
    *
    * @var ?CollectionsReminderSequence $collectionsremindersequence
    */
    public ?CollectionsReminderSequence $collectionsremindersequence;
    
    /**
    *
    * @var ?ColumnDefinition $columndefinition
    */
    public ?ColumnDefinition $columndefinition;
    
    /**
    *
    * @var ?Comment $comment
    */
    public ?Comment $comment;
    
    /**
    *
    * @var ?Configuration $configuration
    */
    public ?Configuration $configuration;
    
    /**
    *
    * @var ?Contact $contact
    */
    public ?Contact $contact;
    
    /**
    *
    * @var ?ContractTerm $contractterm
    */
    public ?ContractTerm $contractterm;
    
    /**
    *
    * @var ?Coupon $coupon
    */
    public ?Coupon $coupon;
    
    /**
    *
    * @var ?CouponCode $couponcode
    */
    public ?CouponCode $couponcode;
    
    /**
    *
    * @var ?CouponSet $couponset
    */
    public ?CouponSet $couponset;
    
    /**
    *
    * @var ?CpqQuoteSignature $cpqquotesignature
    */
    public ?CpqQuoteSignature $cpqquotesignature;
    
    /**
    *
    * @var ?CreditNote $creditnote
    */
    public ?CreditNote $creditnote;
    
    /**
    *
    * @var ?CreditNoteEstimate $creditnoteestimate
    */
    public ?CreditNoteEstimate $creditnoteestimate;
    
    /**
    *
    * @var ?CreditRate $creditrate
    */
    public ?CreditRate $creditrate;
    
    /**
    *
    * @var ?CreditRateOverride $creditrateoverride
    */
    public ?CreditRateOverride $creditrateoverride;
    
    /**
    *
    * @var ?CreditUnit $creditunit
    */
    public ?CreditUnit $creditunit;
    
    /**
    *
    * @var ?CriteriaSchema $criteriaschema
    */
    public ?CriteriaSchema $criteriaschema;
    
    /**
    *
    * @var ?CriteriaValueSchema $criteriavalueschema
    */
    public ?CriteriaValueSchema $criteriavalueschema;
    
    /**
    *
    * @var ?Currency $currency
    */
    public ?Currency $currency;
    
    /**
    *
    * @var ?CustomData $customdata
    */
    public ?CustomData $customdata;
    
    /**
    *
    * @var ?CustomDataSchema $customdataschema
    */
    public ?CustomDataSchema $customdataschema;
    
    /**
    *
    * @var ?Customer $customer
    */
    public ?Customer $customer;
    
    /**
    *
    * @var ?CustomerEntitlement $customerentitlement
    */
    public ?CustomerEntitlement $customerentitlement;
    
    /**
    *
    * @var ?DifferentialPrice $differentialprice
    */
    public ?DifferentialPrice $differentialprice;
    
    /**
    *
    * @var ?Discount $discount
    */
    public ?Discount $discount;
    
    /**
    *
    * @var ?Dispute $dispute
    */
    public ?Dispute $dispute;
    
    /**
    *
    * @var ?Download $download
    */
    public ?Download $download;
    
    /**
    *
    * @var ?DraftRequest $draftrequest
    */
    public ?DraftRequest $draftrequest;
    
    /**
    *
    * @var ?Einvoice $einvoice
    */
    public ?Einvoice $einvoice;
    
    /**
    *
    * @var ?EmailAttachment $emailattachment
    */
    public ?EmailAttachment $emailattachment;
    
    /**
    *
    * @var ?EmailConversation $emailconversation
    */
    public ?EmailConversation $emailconversation;
    
    /**
    *
    * @var ?EmailLog $emaillog
    */
    public ?EmailLog $emaillog;
    
    /**
    *
    * @var ?EmailMessage $emailmessage
    */
    public ?EmailMessage $emailmessage;
    
    /**
    *
    * @var ?Entitlement $entitlement
    */
    public ?Entitlement $entitlement;
    
    /**
    *
    * @var ?EntitlementOverride $entitlementoverride
    */
    public ?EntitlementOverride $entitlementoverride;
    
    /**
    *
    * @var ?Estimate $estimate
    */
    public ?Estimate $estimate;
    
    /**
    *
    * @var ?Event $event
    */
    public ?Event $event;
    
    /**
    *
    * @var ?Execution $execution
    */
    public ?Execution $execution;
    
    /**
    *
    * @var ?Export $export
    */
    public ?Export $export;
    
    /**
    *
    * @var ?Feature $feature
    */
    public ?Feature $feature;
    
    /**
    *
    * @var ?FilterCondition $filtercondition
    */
    public ?FilterCondition $filtercondition;
    
    /**
    *
    * @var ?GatewayErrorDetail $gatewayerrordetail
    */
    public ?GatewayErrorDetail $gatewayerrordetail;
    
    /**
    *
    * @var ?GatewayPaymentMethodToken $gatewaypaymentmethodtoken
    */
    public ?GatewayPaymentMethodToken $gatewaypaymentmethodtoken;
    
    /**
    *
    * @var ?GatewayRequestLog $gatewayrequestlog
    */
    public ?GatewayRequestLog $gatewayrequestlog;
    
    /**
    *
    * @var ?GatewayWebhookLog $gatewaywebhooklog
    */
    public ?GatewayWebhookLog $gatewaywebhooklog;
    
    /**
    *
    * @var ?Gift $gift
    */
    public ?Gift $gift;
    
    /**
    *
    * @var ?GrantBlock $grantblock
    */
    public ?GrantBlock $grantblock;
    
    /**
    *
    * @var ?GroupByAttribute $groupbyattribute
    */
    public ?GroupByAttribute $groupbyattribute;
    
    /**
    *
    * @var ?GroupByRecommendation $groupbyrecommendation
    */
    public ?GroupByRecommendation $groupbyrecommendation;
    
    /**
    *
    * @var ?Hierarchy $hierarchy
    */
    public ?Hierarchy $hierarchy;
    
    /**
    *
    * @var ?HostedPage $hostedpage
    */
    public ?HostedPage $hostedpage;
    
    /**
    *
    * @var ?ImpactedCustomer $impactedcustomer
    */
    public ?ImpactedCustomer $impactedcustomer;
    
    /**
    *
    * @var ?ImpactedItem $impacteditem
    */
    public ?ImpactedItem $impacteditem;
    
    /**
    *
    * @var ?ImpactedItemPrice $impacteditemprice
    */
    public ?ImpactedItemPrice $impacteditemprice;
    
    /**
    *
    * @var ?ImpactedSubscription $impactedsubscription
    */
    public ?ImpactedSubscription $impactedsubscription;
    
    /**
    *
    * @var ?InAppSubscription $inappsubscription
    */
    public ?InAppSubscription $inappsubscription;
    
    /**
    *
    * @var ?Invoice $invoice
    */
    public ?Invoice $invoice;
    
    /**
    *
    * @var ?InvoiceEstimate $invoiceestimate
    */
    public ?InvoiceEstimate $invoiceestimate;
    
    /**
    *
    * @var ?InvoiceRetryContext $invoiceretrycontext
    */
    public ?InvoiceRetryContext $invoiceretrycontext;
    
    /**
    *
    * @var ?Item $item
    */
    public ?Item $item;
    
    /**
    *
    * @var ?ItemEntitlement $itementitlement
    */
    public ?ItemEntitlement $itementitlement;
    
    /**
    *
    * @var ?ItemFamily $itemfamily
    */
    public ?ItemFamily $itemfamily;
    
    /**
    *
    * @var ?ItemPrice $itemprice
    */
    public ?ItemPrice $itemprice;
    
    /**
    *
    * @var ?LedgerAccountBalance $ledgeraccountbalance
    */
    public ?LedgerAccountBalance $ledgeraccountbalance;
    
    /**
    *
    * @var ?LedgerEntry $ledgerentry
    */
    public ?LedgerEntry $ledgerentry;
    
    /**
    *
    * @var ?LedgerOperation $ledgeroperation
    */
    public ?LedgerOperation $ledgeroperation;
    
    /**
    *
    * @var ?Metadata $metadata
    */
    public ?Metadata $metadata;
    
    /**
    *
    * @var ?Meter $meter
    */
    public ?Meter $meter;
    
    /**
    *
    * @var ?MeterConfiguration $meterconfiguration
    */
    public ?MeterConfiguration $meterconfiguration;
    
    /**
    *
    * @var ?MeteredFeature $meteredfeature
    */
    public ?MeteredFeature $meteredfeature;
    
    /**
    *
    * @var ?NonSubscription $nonsubscription
    */
    public ?NonSubscription $nonsubscription;
    
    /**
    *
    * @var ?OfferEvent $offerevent
    */
    public ?OfferEvent $offerevent;
    
    /**
    *
    * @var ?OfferFulfillment $offerfulfillment
    */
    public ?OfferFulfillment $offerfulfillment;
    
    /**
    *
    * @var ?OmnichannelOneTimeOrder $omnichannelonetimeorder
    */
    public ?OmnichannelOneTimeOrder $omnichannelonetimeorder;
    
    /**
    *
    * @var ?OmnichannelOneTimeOrderItem $omnichannelonetimeorderitem
    */
    public ?OmnichannelOneTimeOrderItem $omnichannelonetimeorderitem;
    
    /**
    *
    * @var ?OmnichannelSubscription $omnichannelsubscription
    */
    public ?OmnichannelSubscription $omnichannelsubscription;
    
    /**
    *
    * @var ?OmnichannelSubscriptionItem $omnichannelsubscriptionitem
    */
    public ?OmnichannelSubscriptionItem $omnichannelsubscriptionitem;
    
    /**
    *
    * @var ?OmnichannelSubscriptionItemMetric $omnichannelsubscriptionitemmetric
    */
    public ?OmnichannelSubscriptionItemMetric $omnichannelsubscriptionitemmetric;
    
    /**
    *
    * @var ?OmnichannelSubscriptionItemOffer $omnichannelsubscriptionitemoffer
    */
    public ?OmnichannelSubscriptionItemOffer $omnichannelsubscriptionitemoffer;
    
    /**
    *
    * @var ?OmnichannelSubscriptionItemScheduledChange $omnichannelsubscriptionitemscheduledchange
    */
    public ?OmnichannelSubscriptionItemScheduledChange $omnichannelsubscriptionitemscheduledchange;
    
    /**
    *
    * @var ?OmnichannelTransaction $omnichanneltransaction
    */
    public ?OmnichannelTransaction $omnichanneltransaction;
    
    /**
    *
    * @var ?Order $order
    */
    public ?Order $order;
    
    /**
    *
    * @var ?OrganizationDetail $organizationdetail
    */
    public ?OrganizationDetail $organizationdetail;
    
    /**
    *
    * @var ?PaymentIntent $paymentintent
    */
    public ?PaymentIntent $paymentintent;
    
    /**
    *
    * @var ?PaymentReferenceNumber $paymentreferencenumber
    */
    public ?PaymentReferenceNumber $paymentreferencenumber;
    
    /**
    *
    * @var ?PaymentSchedule $paymentschedule
    */
    public ?PaymentSchedule $paymentschedule;
    
    /**
    *
    * @var ?PaymentScheduleEstimate $paymentscheduleestimate
    */
    public ?PaymentScheduleEstimate $paymentscheduleestimate;
    
    /**
    *
    * @var ?PaymentScheduleScheme $paymentschedulescheme
    */
    public ?PaymentScheduleScheme $paymentschedulescheme;
    
    /**
    *
    * @var ?PaymentSource $paymentsource
    */
    public ?PaymentSource $paymentsource;
    
    /**
    *
    * @var ?PaymentVoucher $paymentvoucher
    */
    public ?PaymentVoucher $paymentvoucher;
    
    /**
    *
    * @var ?PersonalizedOffer $personalizedoffer
    */
    public ?PersonalizedOffer $personalizedoffer;
    
    /**
    *
    * @var ?Plan $plan
    */
    public ?Plan $plan;
    
    /**
    *
    * @var ?PortalSession $portalsession
    */
    public ?PortalSession $portalsession;
    
    /**
    *
    * @var ?Preference $preference
    */
    public ?Preference $preference;
    
    /**
    *
    * @var ?PreferenceDefinition $preferencedefinition
    */
    public ?PreferenceDefinition $preferencedefinition;
    
    /**
    *
    * @var ?PreferenceVariant $preferencevariant
    */
    public ?PreferenceVariant $preferencevariant;
    
    /**
    *
    * @var ?PriceRamp $priceramp
    */
    public ?PriceRamp $priceramp;
    
    /**
    *
    * @var ?PriceVariant $pricevariant
    */
    public ?PriceVariant $pricevariant;
    
    /**
    *
    * @var ?PricingPageSession $pricingpagesession
    */
    public ?PricingPageSession $pricingpagesession;
    
    /**
    *
    * @var ?PrivateNote $privatenote
    */
    public ?PrivateNote $privatenote;
    
    /**
    *
    * @var ?PromotionalCredit $promotionalcredit
    */
    public ?PromotionalCredit $promotionalcredit;
    
    /**
    *
    * @var ?PromotionalGrant $promotionalgrant
    */
    public ?PromotionalGrant $promotionalgrant;
    
    /**
    *
    * @var ?Purchase $purchase
    */
    public ?Purchase $purchase;
    
    /**
    *
    * @var ?Quote $quote
    */
    public ?Quote $quote;
    
    /**
    *
    * @var ?QuoteEntitlement $quoteentitlement
    */
    public ?QuoteEntitlement $quoteentitlement;
    
    /**
    *
    * @var ?QuoteLineGroup $quotelinegroup
    */
    public ?QuoteLineGroup $quotelinegroup;
    
    /**
    *
    * @var ?QuotedCharge $quotedcharge
    */
    public ?QuotedCharge $quotedcharge;
    
    /**
    *
    * @var ?QuotedDeltaRamp $quoteddeltaramp
    */
    public ?QuotedDeltaRamp $quoteddeltaramp;
    
    /**
    *
    * @var ?QuotedRamp $quotedramp
    */
    public ?QuotedRamp $quotedramp;
    
    /**
    *
    * @var ?QuotedSubscription $quotedsubscription
    */
    public ?QuotedSubscription $quotedsubscription;
    
    /**
    *
    * @var ?Ramp $ramp
    */
    public ?Ramp $ramp;
    
    /**
    *
    * @var ?RampInterval $rampinterval
    */
    public ?RampInterval $rampinterval;
    
    /**
    *
    * @var ?RecordedPurchase $recordedpurchase
    */
    public ?RecordedPurchase $recordedpurchase;
    
    /**
    *
    * @var ?ResourceMigration $resourcemigration
    */
    public ?ResourceMigration $resourcemigration;
    
    /**
    *
    * @var ?RetrySegment $retrysegment
    */
    public ?RetrySegment $retrysegment;
    
    /**
    *
    * @var ?Rule $rule
    */
    public ?Rule $rule;
    
    /**
    *
    * @var ?SiteMigrationDetail $sitemigrationdetail
    */
    public ?SiteMigrationDetail $sitemigrationdetail;
    
    /**
    *
    * @var ?Subscription $subscription
    */
    public ?Subscription $subscription;
    
    /**
    *
    * @var ?SubscriptionCreditRate $subscriptioncreditrate
    */
    public ?SubscriptionCreditRate $subscriptioncreditrate;
    
    /**
    *
    * @var ?SubscriptionEntitlement $subscriptionentitlement
    */
    public ?SubscriptionEntitlement $subscriptionentitlement;
    
    /**
    *
    * @var ?SubscriptionEntitlementsCreatedDetail $subscriptionentitlementscreateddetail
    */
    public ?SubscriptionEntitlementsCreatedDetail $subscriptionentitlementscreateddetail;
    
    /**
    *
    * @var ?SubscriptionEntitlementsUpdatedDetail $subscriptionentitlementsupdateddetail
    */
    public ?SubscriptionEntitlementsUpdatedDetail $subscriptionentitlementsupdateddetail;
    
    /**
    *
    * @var ?SubscriptionEstimate $subscriptionestimate
    */
    public ?SubscriptionEstimate $subscriptionestimate;
    
    /**
    *
    * @var ?TaxWithheld $taxwithheld
    */
    public ?TaxWithheld $taxwithheld;
    
    /**
    *
    * @var ?ThirdPartyPaymentMethod $thirdpartypaymentmethod
    */
    public ?ThirdPartyPaymentMethod $thirdpartypaymentmethod;
    
    /**
    *
    * @var ?TimeMachine $timemachine
    */
    public ?TimeMachine $timemachine;
    
    /**
    *
    * @var ?Token $token
    */
    public ?Token $token;
    
    /**
    *
    * @var ?Transaction $transaction
    */
    public ?Transaction $transaction;
    
    /**
    *
    * @var ?UnbilledCharge $unbilledcharge
    */
    public ?UnbilledCharge $unbilledcharge;
    
    /**
    *
    * @var ?Usage $usage
    */
    public ?Usage $usage;
    
    /**
    *
    * @var ?UsageCharge $usagecharge
    */
    public ?UsageCharge $usagecharge;
    
    /**
    *
    * @var ?UsageEvent $usageevent
    */
    public ?UsageEvent $usageevent;
    
    /**
    *
    * @var ?UsageFile $usagefile
    */
    public ?UsageFile $usagefile;
    
    /**
    *
    * @var ?UsageSummary $usagesummary
    */
    public ?UsageSummary $usagesummary;
    
    /**
    *
    * @var ?ValueSchema $valueschema
    */
    public ?ValueSchema $valueschema;
    
    /**
    *
    * @var ?VaultedPaymentMethod $vaultedpaymentmethod
    */
    public ?VaultedPaymentMethod $vaultedpaymentmethod;
    
    /**
    *
    * @var ?VirtualBankAccount $virtualbankaccount
    */
    public ?VirtualBankAccount $virtualbankaccount;
    
    /**
    *
    * @var ?WebhookEndpoint $webhookendpoint
    */
    public ?WebhookEndpoint $webhookendpoint;
    
    /**
    * @var array<string> $knownFields
    */
    protected static array $knownFields = [ "addon" , "address" , "advance_invoice_schedule" , "alert" , "alert_status" , "allowed_value" , "applicability" , "applied_rule" , "apply_rule" , "async_response" , "async_response_list" , "attached_item" , "attribute" , "billing_configuration" , "billing_line_item" , "billing_metadata" , "brand" , "business_entity" , "business_entity_transfer" , "business_rule" , "business_ruleset" , "business_ruleset_rule" , "card" , "citation" , "collections_dispute" , "collections_payment_promise" , "collections_reminder_sequence" , "column_definition" , "comment" , "configuration" , "contact" , "contract_term" , "coupon" , "coupon_code" , "coupon_set" , "cpq_quote_signature" , "credit_note" , "credit_note_estimate" , "credit_rate" , "credit_rate_override" , "credit_unit" , "criteria_schema" , "criteria_value_schema" , "currency" , "custom_data" , "custom_data_schema" , "customer" , "customer_entitlement" , "differential_price" , "discount" , "dispute" , "download" , "draft_request" , "einvoice" , "email_attachment" , "email_conversation" , "email_log" , "email_message" , "entitlement" , "entitlement_override" , "estimate" , "event" , "execution" , "export" , "feature" , "filter_condition" , "gateway_error_detail" , "gateway_payment_method_token" , "gateway_request_log" , "gateway_webhook_log" , "gift" , "grant_block" , "group_by_attribute" , "group_by_recommendation" , "hierarchy" , "hosted_page" , "impacted_customer" , "impacted_item" , "impacted_item_price" , "impacted_subscription" , "in_app_subscription" , "invoice" , "invoice_estimate" , "invoice_retry_context" , "item" , "item_entitlement" , "item_family" , "item_price" , "ledger_account_balance" , "ledger_entry" , "ledger_operation" , "metadata" , "meter" , "meter_configuration" , "metered_feature" , "non_subscription" , "offer_event" , "offer_fulfillment" , "omnichannel_one_time_order" , "omnichannel_one_time_order_item" , "omnichannel_subscription" , "omnichannel_subscription_item" , "omnichannel_subscription_item_metric" , "omnichannel_subscription_item_offer" , "omnichannel_subscription_item_scheduled_change" , "omnichannel_transaction" , "order" , "organization_detail" , "payment_intent" , "payment_reference_number" , "payment_schedule" , "payment_schedule_estimate" , "payment_schedule_scheme" , "payment_source" , "payment_voucher" , "personalized_offer" , "plan" , "portal_session" , "preference" , "preference_definition" , "preference_variant" , "price_ramp" , "price_variant" , "pricing_page_session" , "private_note" , "promotional_credit" , "promotional_grant" , "purchase" , "quote" , "quote_entitlement" , "quote_line_group" , "quoted_charge" , "quoted_delta_ramp" , "quoted_ramp" , "quoted_subscription" , "ramp" , "ramp_interval" , "recorded_purchase" , "resource_migration" , "retry_segment" , "rule" , "site_migration_detail" , "subscription" , "subscription_credit_rate" , "subscription_entitlement" , "subscription_entitlements_created_detail" , "subscription_entitlements_updated_detail" , "subscription_estimate" , "tax_withheld" , "third_party_payment_method" , "time_machine" , "token" , "transaction" , "unbilled_charge" , "usage" , "usage_charge" , "usage_event" , "usage_file" , "usage_summary" , "value_schema" , "vaulted_payment_method" , "virtual_bank_account" , "webhook_endpoint"  ];

    /**
    * dynamic properties for resources
    * @var array<mixed> $_data;
    */
    protected $_data = [];

    private function __construct(
        ?Addon $addon,
        ?Address $address,
        ?AdvanceInvoiceSchedule $advanceinvoiceschedule,
        ?Alert $alert,
        ?AlertStatus $alertstatus,
        ?AllowedValue $allowedvalue,
        ?Applicability $applicability,
        ?AppliedRule $appliedrule,
        ?ApplyRule $applyrule,
        ?AsyncResponse $asyncresponse,
        ?AsyncResponseList $asyncresponselist,
        ?AttachedItem $attacheditem,
        ?Attribute $attribute,
        ?BillingConfiguration $billingconfiguration,
        ?BillingLineItem $billinglineitem,
        ?BillingMetadata $billingmetadata,
        ?Brand $brand,
        ?BusinessEntity $businessentity,
        ?BusinessEntityTransfer $businessentitytransfer,
        ?BusinessRule $businessrule,
        ?BusinessRuleset $businessruleset,
        ?BusinessRulesetRule $businessrulesetrule,
        ?Card $card,
        ?Citation $citation,
        ?CollectionsDispute $collectionsdispute,
        ?CollectionsPaymentPromise $collectionspaymentpromise,
        ?CollectionsReminderSequence $collectionsremindersequence,
        ?ColumnDefinition $columndefinition,
        ?Comment $comment,
        ?Configuration $configuration,
        ?Contact $contact,
        ?ContractTerm $contractterm,
        ?Coupon $coupon,
        ?CouponCode $couponcode,
        ?CouponSet $couponset,
        ?CpqQuoteSignature $cpqquotesignature,
        ?CreditNote $creditnote,
        ?CreditNoteEstimate $creditnoteestimate,
        ?CreditRate $creditrate,
        ?CreditRateOverride $creditrateoverride,
        ?CreditUnit $creditunit,
        ?CriteriaSchema $criteriaschema,
        ?CriteriaValueSchema $criteriavalueschema,
        ?Currency $currency,
        ?CustomData $customdata,
        ?CustomDataSchema $customdataschema,
        ?Customer $customer,
        ?CustomerEntitlement $customerentitlement,
        ?DifferentialPrice $differentialprice,
        ?Discount $discount,
        ?Dispute $dispute,
        ?Download $download,
        ?DraftRequest $draftrequest,
        ?Einvoice $einvoice,
        ?EmailAttachment $emailattachment,
        ?EmailConversation $emailconversation,
        ?EmailLog $emaillog,
        ?EmailMessage $emailmessage,
        ?Entitlement $entitlement,
        ?EntitlementOverride $entitlementoverride,
        ?Estimate $estimate,
        ?Event $event,
        ?Execution $execution,
        ?Export $export,
        ?Feature $feature,
        ?FilterCondition $filtercondition,
        ?GatewayErrorDetail $gatewayerrordetail,
        ?GatewayPaymentMethodToken $gatewaypaymentmethodtoken,
        ?GatewayRequestLog $gatewayrequestlog,
        ?GatewayWebhookLog $gatewaywebhooklog,
        ?Gift $gift,
        ?GrantBlock $grantblock,
        ?GroupByAttribute $groupbyattribute,
        ?GroupByRecommendation $groupbyrecommendation,
        ?Hierarchy $hierarchy,
        ?HostedPage $hostedpage,
        ?ImpactedCustomer $impactedcustomer,
        ?ImpactedItem $impacteditem,
        ?ImpactedItemPrice $impacteditemprice,
        ?ImpactedSubscription $impactedsubscription,
        ?InAppSubscription $inappsubscription,
        ?Invoice $invoice,
        ?InvoiceEstimate $invoiceestimate,
        ?InvoiceRetryContext $invoiceretrycontext,
        ?Item $item,
        ?ItemEntitlement $itementitlement,
        ?ItemFamily $itemfamily,
        ?ItemPrice $itemprice,
        ?LedgerAccountBalance $ledgeraccountbalance,
        ?LedgerEntry $ledgerentry,
        ?LedgerOperation $ledgeroperation,
        ?Metadata $metadata,
        ?Meter $meter,
        ?MeterConfiguration $meterconfiguration,
        ?MeteredFeature $meteredfeature,
        ?NonSubscription $nonsubscription,
        ?OfferEvent $offerevent,
        ?OfferFulfillment $offerfulfillment,
        ?OmnichannelOneTimeOrder $omnichannelonetimeorder,
        ?OmnichannelOneTimeOrderItem $omnichannelonetimeorderitem,
        ?OmnichannelSubscription $omnichannelsubscription,
        ?OmnichannelSubscriptionItem $omnichannelsubscriptionitem,
        ?OmnichannelSubscriptionItemMetric $omnichannelsubscriptionitemmetric,
        ?OmnichannelSubscriptionItemOffer $omnichannelsubscriptionitemoffer,
        ?OmnichannelSubscriptionItemScheduledChange $omnichannelsubscriptionitemscheduledchange,
        ?OmnichannelTransaction $omnichanneltransaction,
        ?Order $order,
        ?OrganizationDetail $organizationdetail,
        ?PaymentIntent $paymentintent,
        ?PaymentReferenceNumber $paymentreferencenumber,
        ?PaymentSchedule $paymentschedule,
        ?PaymentScheduleEstimate $paymentscheduleestimate,
        ?PaymentScheduleScheme $paymentschedulescheme,
        ?PaymentSource $paymentsource,
        ?PaymentVoucher $paymentvoucher,
        ?PersonalizedOffer $personalizedoffer,
        ?Plan $plan,
        ?PortalSession $portalsession,
        ?Preference $preference,
        ?PreferenceDefinition $preferencedefinition,
        ?PreferenceVariant $preferencevariant,
        ?PriceRamp $priceramp,
        ?PriceVariant $pricevariant,
        ?PricingPageSession $pricingpagesession,
        ?PrivateNote $privatenote,
        ?PromotionalCredit $promotionalcredit,
        ?PromotionalGrant $promotionalgrant,
        ?Purchase $purchase,
        ?Quote $quote,
        ?QuoteEntitlement $quoteentitlement,
        ?QuoteLineGroup $quotelinegroup,
        ?QuotedCharge $quotedcharge,
        ?QuotedDeltaRamp $quoteddeltaramp,
        ?QuotedRamp $quotedramp,
        ?QuotedSubscription $quotedsubscription,
        ?Ramp $ramp,
        ?RampInterval $rampinterval,
        ?RecordedPurchase $recordedpurchase,
        ?ResourceMigration $resourcemigration,
        ?RetrySegment $retrysegment,
        ?Rule $rule,
        ?SiteMigrationDetail $sitemigrationdetail,
        ?Subscription $subscription,
        ?SubscriptionCreditRate $subscriptioncreditrate,
        ?SubscriptionEntitlement $subscriptionentitlement,
        ?SubscriptionEntitlementsCreatedDetail $subscriptionentitlementscreateddetail,
        ?SubscriptionEntitlementsUpdatedDetail $subscriptionentitlementsupdateddetail,
        ?SubscriptionEstimate $subscriptionestimate,
        ?TaxWithheld $taxwithheld,
        ?ThirdPartyPaymentMethod $thirdpartypaymentmethod,
        ?TimeMachine $timemachine,
        ?Token $token,
        ?Transaction $transaction,
        ?UnbilledCharge $unbilledcharge,
        ?Usage $usage,
        ?UsageCharge $usagecharge,
        ?UsageEvent $usageevent,
        ?UsageFile $usagefile,
        ?UsageSummary $usagesummary,
        ?ValueSchema $valueschema,
        ?VaultedPaymentMethod $vaultedpaymentmethod,
        ?VirtualBankAccount $virtualbankaccount,
        ?WebhookEndpoint $webhookendpoint,
    )
    { 
        $this->addon = $addon;
        $this->address = $address;
        $this->advanceinvoiceschedule = $advanceinvoiceschedule;
        $this->alert = $alert;
        $this->alertstatus = $alertstatus;
        $this->allowedvalue = $allowedvalue;
        $this->applicability = $applicability;
        $this->appliedrule = $appliedrule;
        $this->applyrule = $applyrule;
        $this->asyncresponse = $asyncresponse;
        $this->asyncresponselist = $asyncresponselist;
        $this->attacheditem = $attacheditem;
        $this->attribute = $attribute;
        $this->billingconfiguration = $billingconfiguration;
        $this->billinglineitem = $billinglineitem;
        $this->billingmetadata = $billingmetadata;
        $this->brand = $brand;
        $this->businessentity = $businessentity;
        $this->businessentitytransfer = $businessentitytransfer;
        $this->businessrule = $businessrule;
        $this->businessruleset = $businessruleset;
        $this->businessrulesetrule = $businessrulesetrule;
        $this->card = $card;
        $this->citation = $citation;
        $this->collectionsdispute = $collectionsdispute;
        $this->collectionspaymentpromise = $collectionspaymentpromise;
        $this->collectionsremindersequence = $collectionsremindersequence;
        $this->columndefinition = $columndefinition;
        $this->comment = $comment;
        $this->configuration = $configuration;
        $this->contact = $contact;
        $this->contractterm = $contractterm;
        $this->coupon = $coupon;
        $this->couponcode = $couponcode;
        $this->couponset = $couponset;
        $this->cpqquotesignature = $cpqquotesignature;
        $this->creditnote = $creditnote;
        $this->creditnoteestimate = $creditnoteestimate;
        $this->creditrate = $creditrate;
        $this->creditrateoverride = $creditrateoverride;
        $this->creditunit = $creditunit;
        $this->criteriaschema = $criteriaschema;
        $this->criteriavalueschema = $criteriavalueschema;
        $this->currency = $currency;
        $this->customdata = $customdata;
        $this->customdataschema = $customdataschema;
        $this->customer = $customer;
        $this->customerentitlement = $customerentitlement;
        $this->differentialprice = $differentialprice;
        $this->discount = $discount;
        $this->dispute = $dispute;
        $this->download = $download;
        $this->draftrequest = $draftrequest;
        $this->einvoice = $einvoice;
        $this->emailattachment = $emailattachment;
        $this->emailconversation = $emailconversation;
        $this->emaillog = $emaillog;
        $this->emailmessage = $emailmessage;
        $this->entitlement = $entitlement;
        $this->entitlementoverride = $entitlementoverride;
        $this->estimate = $estimate;
        $this->event = $event;
        $this->execution = $execution;
        $this->export = $export;
        $this->feature = $feature;
        $this->filtercondition = $filtercondition;
        $this->gatewayerrordetail = $gatewayerrordetail;
        $this->gatewaypaymentmethodtoken = $gatewaypaymentmethodtoken;
        $this->gatewayrequestlog = $gatewayrequestlog;
        $this->gatewaywebhooklog = $gatewaywebhooklog;
        $this->gift = $gift;
        $this->grantblock = $grantblock;
        $this->groupbyattribute = $groupbyattribute;
        $this->groupbyrecommendation = $groupbyrecommendation;
        $this->hierarchy = $hierarchy;
        $this->hostedpage = $hostedpage;
        $this->impactedcustomer = $impactedcustomer;
        $this->impacteditem = $impacteditem;
        $this->impacteditemprice = $impacteditemprice;
        $this->impactedsubscription = $impactedsubscription;
        $this->inappsubscription = $inappsubscription;
        $this->invoice = $invoice;
        $this->invoiceestimate = $invoiceestimate;
        $this->invoiceretrycontext = $invoiceretrycontext;
        $this->item = $item;
        $this->itementitlement = $itementitlement;
        $this->itemfamily = $itemfamily;
        $this->itemprice = $itemprice;
        $this->ledgeraccountbalance = $ledgeraccountbalance;
        $this->ledgerentry = $ledgerentry;
        $this->ledgeroperation = $ledgeroperation;
        $this->metadata = $metadata;
        $this->meter = $meter;
        $this->meterconfiguration = $meterconfiguration;
        $this->meteredfeature = $meteredfeature;
        $this->nonsubscription = $nonsubscription;
        $this->offerevent = $offerevent;
        $this->offerfulfillment = $offerfulfillment;
        $this->omnichannelonetimeorder = $omnichannelonetimeorder;
        $this->omnichannelonetimeorderitem = $omnichannelonetimeorderitem;
        $this->omnichannelsubscription = $omnichannelsubscription;
        $this->omnichannelsubscriptionitem = $omnichannelsubscriptionitem;
        $this->omnichannelsubscriptionitemmetric = $omnichannelsubscriptionitemmetric;
        $this->omnichannelsubscriptionitemoffer = $omnichannelsubscriptionitemoffer;
        $this->omnichannelsubscriptionitemscheduledchange = $omnichannelsubscriptionitemscheduledchange;
        $this->omnichanneltransaction = $omnichanneltransaction;
        $this->order = $order;
        $this->organizationdetail = $organizationdetail;
        $this->paymentintent = $paymentintent;
        $this->paymentreferencenumber = $paymentreferencenumber;
        $this->paymentschedule = $paymentschedule;
        $this->paymentscheduleestimate = $paymentscheduleestimate;
        $this->paymentschedulescheme = $paymentschedulescheme;
        $this->paymentsource = $paymentsource;
        $this->paymentvoucher = $paymentvoucher;
        $this->personalizedoffer = $personalizedoffer;
        $this->plan = $plan;
        $this->portalsession = $portalsession;
        $this->preference = $preference;
        $this->preferencedefinition = $preferencedefinition;
        $this->preferencevariant = $preferencevariant;
        $this->priceramp = $priceramp;
        $this->pricevariant = $pricevariant;
        $this->pricingpagesession = $pricingpagesession;
        $this->privatenote = $privatenote;
        $this->promotionalcredit = $promotionalcredit;
        $this->promotionalgrant = $promotionalgrant;
        $this->purchase = $purchase;
        $this->quote = $quote;
        $this->quoteentitlement = $quoteentitlement;
        $this->quotelinegroup = $quotelinegroup;
        $this->quotedcharge = $quotedcharge;
        $this->quoteddeltaramp = $quoteddeltaramp;
        $this->quotedramp = $quotedramp;
        $this->quotedsubscription = $quotedsubscription;
        $this->ramp = $ramp;
        $this->rampinterval = $rampinterval;
        $this->recordedpurchase = $recordedpurchase;
        $this->resourcemigration = $resourcemigration;
        $this->retrysegment = $retrysegment;
        $this->rule = $rule;
        $this->sitemigrationdetail = $sitemigrationdetail;
        $this->subscription = $subscription;
        $this->subscriptioncreditrate = $subscriptioncreditrate;
        $this->subscriptionentitlement = $subscriptionentitlement;
        $this->subscriptionentitlementscreateddetail = $subscriptionentitlementscreateddetail;
        $this->subscriptionentitlementsupdateddetail = $subscriptionentitlementsupdateddetail;
        $this->subscriptionestimate = $subscriptionestimate;
        $this->taxwithheld = $taxwithheld;
        $this->thirdpartypaymentmethod = $thirdpartypaymentmethod;
        $this->timemachine = $timemachine;
        $this->token = $token;
        $this->transaction = $transaction;
        $this->unbilledcharge = $unbilledcharge;
        $this->usage = $usage;
        $this->usagecharge = $usagecharge;
        $this->usageevent = $usageevent;
        $this->usagefile = $usagefile;
        $this->usagesummary = $usagesummary;
        $this->valueschema = $valueschema;
        $this->vaultedpaymentmethod = $vaultedpaymentmethod;
        $this->virtualbankaccount = $virtualbankaccount;
        $this->webhookendpoint = $webhookendpoint;   
    }

    public static function from(array $resourceAttributes): self
    { 
        $returnData = new self( isset($resourceAttributes['addon']) ? Addon::from($resourceAttributes['addon']) : null,
        isset($resourceAttributes['address']) ? Address::from($resourceAttributes['address']) : null,
        isset($resourceAttributes['advance_invoice_schedule']) ? AdvanceInvoiceSchedule::from($resourceAttributes['advance_invoice_schedule']) : null,
        isset($resourceAttributes['alert']) ? Alert::from($resourceAttributes['alert']) : null,
        isset($resourceAttributes['alert_status']) ? AlertStatus::from($resourceAttributes['alert_status']) : null,
        isset($resourceAttributes['allowed_value']) ? AllowedValue::from($resourceAttributes['allowed_value']) : null,
        isset($resourceAttributes['applicability']) ? Applicability::from($resourceAttributes['applicability']) : null,
        isset($resourceAttributes['applied_rule']) ? AppliedRule::from($resourceAttributes['applied_rule']) : null,
        isset($resourceAttributes['apply_rule']) ? ApplyRule::from($resourceAttributes['apply_rule']) : null,
        isset($resourceAttributes['async_response']) ? AsyncResponse::from($resourceAttributes['async_response']) : null,
        isset($resourceAttributes['async_response_list']) ? AsyncResponseList::from($resourceAttributes['async_response_list']) : null,
        isset($resourceAttributes['attached_item']) ? AttachedItem::from($resourceAttributes['attached_item']) : null,
        isset($resourceAttributes['attribute']) ? Attribute::from($resourceAttributes['attribute']) : null,
        isset($resourceAttributes['billing_configuration']) ? BillingConfiguration::from($resourceAttributes['billing_configuration']) : null,
        isset($resourceAttributes['billing_line_item']) ? BillingLineItem::from($resourceAttributes['billing_line_item']) : null,
        isset($resourceAttributes['billing_metadata']) ? BillingMetadata::from($resourceAttributes['billing_metadata']) : null,
        isset($resourceAttributes['brand']) ? Brand::from($resourceAttributes['brand']) : null,
        isset($resourceAttributes['business_entity']) ? BusinessEntity::from($resourceAttributes['business_entity']) : null,
        isset($resourceAttributes['business_entity_transfer']) ? BusinessEntityTransfer::from($resourceAttributes['business_entity_transfer']) : null,
        isset($resourceAttributes['business_rule']) ? BusinessRule::from($resourceAttributes['business_rule']) : null,
        isset($resourceAttributes['business_ruleset']) ? BusinessRuleset::from($resourceAttributes['business_ruleset']) : null,
        isset($resourceAttributes['business_ruleset_rule']) ? BusinessRulesetRule::from($resourceAttributes['business_ruleset_rule']) : null,
        isset($resourceAttributes['card']) ? Card::from($resourceAttributes['card']) : null,
        isset($resourceAttributes['citation']) ? Citation::from($resourceAttributes['citation']) : null,
        isset($resourceAttributes['collections_dispute']) ? CollectionsDispute::from($resourceAttributes['collections_dispute']) : null,
        isset($resourceAttributes['collections_payment_promise']) ? CollectionsPaymentPromise::from($resourceAttributes['collections_payment_promise']) : null,
        isset($resourceAttributes['collections_reminder_sequence']) ? CollectionsReminderSequence::from($resourceAttributes['collections_reminder_sequence']) : null,
        isset($resourceAttributes['column_definition']) ? ColumnDefinition::from($resourceAttributes['column_definition']) : null,
        isset($resourceAttributes['comment']) ? Comment::from($resourceAttributes['comment']) : null,
        isset($resourceAttributes['configuration']) ? Configuration::from($resourceAttributes['configuration']) : null,
        isset($resourceAttributes['contact']) ? Contact::from($resourceAttributes['contact']) : null,
        isset($resourceAttributes['contract_term']) ? ContractTerm::from($resourceAttributes['contract_term']) : null,
        isset($resourceAttributes['coupon']) ? Coupon::from($resourceAttributes['coupon']) : null,
        isset($resourceAttributes['coupon_code']) ? CouponCode::from($resourceAttributes['coupon_code']) : null,
        isset($resourceAttributes['coupon_set']) ? CouponSet::from($resourceAttributes['coupon_set']) : null,
        isset($resourceAttributes['cpq_quote_signature']) ? CpqQuoteSignature::from($resourceAttributes['cpq_quote_signature']) : null,
        isset($resourceAttributes['credit_note']) ? CreditNote::from($resourceAttributes['credit_note']) : null,
        isset($resourceAttributes['credit_note_estimate']) ? CreditNoteEstimate::from($resourceAttributes['credit_note_estimate']) : null,
        isset($resourceAttributes['credit_rate']) ? CreditRate::from($resourceAttributes['credit_rate']) : null,
        isset($resourceAttributes['credit_rate_override']) ? CreditRateOverride::from($resourceAttributes['credit_rate_override']) : null,
        isset($resourceAttributes['credit_unit']) ? CreditUnit::from($resourceAttributes['credit_unit']) : null,
        isset($resourceAttributes['criteria_schema']) ? CriteriaSchema::from($resourceAttributes['criteria_schema']) : null,
        isset($resourceAttributes['criteria_value_schema']) ? CriteriaValueSchema::from($resourceAttributes['criteria_value_schema']) : null,
        isset($resourceAttributes['currency']) ? Currency::from($resourceAttributes['currency']) : null,
        isset($resourceAttributes['custom_data']) ? CustomData::from($resourceAttributes['custom_data']) : null,
        isset($resourceAttributes['custom_data_schema']) ? CustomDataSchema::from($resourceAttributes['custom_data_schema']) : null,
        isset($resourceAttributes['customer']) ? Customer::from($resourceAttributes['customer']) : null,
        isset($resourceAttributes['customer_entitlement']) ? CustomerEntitlement::from($resourceAttributes['customer_entitlement']) : null,
        isset($resourceAttributes['differential_price']) ? DifferentialPrice::from($resourceAttributes['differential_price']) : null,
        isset($resourceAttributes['discount']) ? Discount::from($resourceAttributes['discount']) : null,
        isset($resourceAttributes['dispute']) ? Dispute::from($resourceAttributes['dispute']) : null,
        isset($resourceAttributes['download']) ? Download::from($resourceAttributes['download']) : null,
        isset($resourceAttributes['draft_request']) ? DraftRequest::from($resourceAttributes['draft_request']) : null,
        isset($resourceAttributes['einvoice']) ? Einvoice::from($resourceAttributes['einvoice']) : null,
        isset($resourceAttributes['email_attachment']) ? EmailAttachment::from($resourceAttributes['email_attachment']) : null,
        isset($resourceAttributes['email_conversation']) ? EmailConversation::from($resourceAttributes['email_conversation']) : null,
        isset($resourceAttributes['email_log']) ? EmailLog::from($resourceAttributes['email_log']) : null,
        isset($resourceAttributes['email_message']) ? EmailMessage::from($resourceAttributes['email_message']) : null,
        isset($resourceAttributes['entitlement']) ? Entitlement::from($resourceAttributes['entitlement']) : null,
        isset($resourceAttributes['entitlement_override']) ? EntitlementOverride::from($resourceAttributes['entitlement_override']) : null,
        isset($resourceAttributes['estimate']) ? Estimate::from($resourceAttributes['estimate']) : null,
        isset($resourceAttributes['event']) ? Event::from($resourceAttributes['event']) : null,
        isset($resourceAttributes['execution']) ? Execution::from($resourceAttributes['execution']) : null,
        isset($resourceAttributes['export']) ? Export::from($resourceAttributes['export']) : null,
        isset($resourceAttributes['feature']) ? Feature::from($resourceAttributes['feature']) : null,
        isset($resourceAttributes['filter_condition']) ? FilterCondition::from($resourceAttributes['filter_condition']) : null,
        isset($resourceAttributes['gateway_error_detail']) ? GatewayErrorDetail::from($resourceAttributes['gateway_error_detail']) : null,
        isset($resourceAttributes['gateway_payment_method_token']) ? GatewayPaymentMethodToken::from($resourceAttributes['gateway_payment_method_token']) : null,
        isset($resourceAttributes['gateway_request_log']) ? GatewayRequestLog::from($resourceAttributes['gateway_request_log']) : null,
        isset($resourceAttributes['gateway_webhook_log']) ? GatewayWebhookLog::from($resourceAttributes['gateway_webhook_log']) : null,
        isset($resourceAttributes['gift']) ? Gift::from($resourceAttributes['gift']) : null,
        isset($resourceAttributes['grant_block']) ? GrantBlock::from($resourceAttributes['grant_block']) : null,
        isset($resourceAttributes['group_by_attribute']) ? GroupByAttribute::from($resourceAttributes['group_by_attribute']) : null,
        isset($resourceAttributes['group_by_recommendation']) ? GroupByRecommendation::from($resourceAttributes['group_by_recommendation']) : null,
        isset($resourceAttributes['hierarchy']) ? Hierarchy::from($resourceAttributes['hierarchy']) : null,
        isset($resourceAttributes['hosted_page']) ? HostedPage::from($resourceAttributes['hosted_page']) : null,
        isset($resourceAttributes['impacted_customer']) ? ImpactedCustomer::from($resourceAttributes['impacted_customer']) : null,
        isset($resourceAttributes['impacted_item']) ? ImpactedItem::from($resourceAttributes['impacted_item']) : null,
        isset($resourceAttributes['impacted_item_price']) ? ImpactedItemPrice::from($resourceAttributes['impacted_item_price']) : null,
        isset($resourceAttributes['impacted_subscription']) ? ImpactedSubscription::from($resourceAttributes['impacted_subscription']) : null,
        isset($resourceAttributes['in_app_subscription']) ? InAppSubscription::from($resourceAttributes['in_app_subscription']) : null,
        isset($resourceAttributes['invoice']) ? Invoice::from($resourceAttributes['invoice']) : null,
        isset($resourceAttributes['invoice_estimate']) ? InvoiceEstimate::from($resourceAttributes['invoice_estimate']) : null,
        isset($resourceAttributes['invoice_retry_context']) ? InvoiceRetryContext::from($resourceAttributes['invoice_retry_context']) : null,
        isset($resourceAttributes['item']) ? Item::from($resourceAttributes['item']) : null,
        isset($resourceAttributes['item_entitlement']) ? ItemEntitlement::from($resourceAttributes['item_entitlement']) : null,
        isset($resourceAttributes['item_family']) ? ItemFamily::from($resourceAttributes['item_family']) : null,
        isset($resourceAttributes['item_price']) ? ItemPrice::from($resourceAttributes['item_price']) : null,
        isset($resourceAttributes['ledger_account_balance']) ? LedgerAccountBalance::from($resourceAttributes['ledger_account_balance']) : null,
        isset($resourceAttributes['ledger_entry']) ? LedgerEntry::from($resourceAttributes['ledger_entry']) : null,
        isset($resourceAttributes['ledger_operation']) ? LedgerOperation::from($resourceAttributes['ledger_operation']) : null,
        isset($resourceAttributes['metadata']) ? Metadata::from($resourceAttributes['metadata']) : null,
        isset($resourceAttributes['meter']) ? Meter::from($resourceAttributes['meter']) : null,
        isset($resourceAttributes['meter_configuration']) ? MeterConfiguration::from($resourceAttributes['meter_configuration']) : null,
        isset($resourceAttributes['metered_feature']) ? MeteredFeature::from($resourceAttributes['metered_feature']) : null,
        isset($resourceAttributes['non_subscription']) ? NonSubscription::from($resourceAttributes['non_subscription']) : null,
        isset($resourceAttributes['offer_event']) ? OfferEvent::from($resourceAttributes['offer_event']) : null,
        isset($resourceAttributes['offer_fulfillment']) ? OfferFulfillment::from($resourceAttributes['offer_fulfillment']) : null,
        isset($resourceAttributes['omnichannel_one_time_order']) ? OmnichannelOneTimeOrder::from($resourceAttributes['omnichannel_one_time_order']) : null,
        isset($resourceAttributes['omnichannel_one_time_order_item']) ? OmnichannelOneTimeOrderItem::from($resourceAttributes['omnichannel_one_time_order_item']) : null,
        isset($resourceAttributes['omnichannel_subscription']) ? OmnichannelSubscription::from($resourceAttributes['omnichannel_subscription']) : null,
        isset($resourceAttributes['omnichannel_subscription_item']) ? OmnichannelSubscriptionItem::from($resourceAttributes['omnichannel_subscription_item']) : null,
        isset($resourceAttributes['omnichannel_subscription_item_metric']) ? OmnichannelSubscriptionItemMetric::from($resourceAttributes['omnichannel_subscription_item_metric']) : null,
        isset($resourceAttributes['omnichannel_subscription_item_offer']) ? OmnichannelSubscriptionItemOffer::from($resourceAttributes['omnichannel_subscription_item_offer']) : null,
        isset($resourceAttributes['omnichannel_subscription_item_scheduled_change']) ? OmnichannelSubscriptionItemScheduledChange::from($resourceAttributes['omnichannel_subscription_item_scheduled_change']) : null,
        isset($resourceAttributes['omnichannel_transaction']) ? OmnichannelTransaction::from($resourceAttributes['omnichannel_transaction']) : null,
        isset($resourceAttributes['order']) ? Order::from($resourceAttributes['order']) : null,
        isset($resourceAttributes['organization_detail']) ? OrganizationDetail::from($resourceAttributes['organization_detail']) : null,
        isset($resourceAttributes['payment_intent']) ? PaymentIntent::from($resourceAttributes['payment_intent']) : null,
        isset($resourceAttributes['payment_reference_number']) ? PaymentReferenceNumber::from($resourceAttributes['payment_reference_number']) : null,
        isset($resourceAttributes['payment_schedule']) ? PaymentSchedule::from($resourceAttributes['payment_schedule']) : null,
        isset($resourceAttributes['payment_schedule_estimate']) ? PaymentScheduleEstimate::from($resourceAttributes['payment_schedule_estimate']) : null,
        isset($resourceAttributes['payment_schedule_scheme']) ? PaymentScheduleScheme::from($resourceAttributes['payment_schedule_scheme']) : null,
        isset($resourceAttributes['payment_source']) ? PaymentSource::from($resourceAttributes['payment_source']) : null,
        isset($resourceAttributes['payment_voucher']) ? PaymentVoucher::from($resourceAttributes['payment_voucher']) : null,
        isset($resourceAttributes['personalized_offer']) ? PersonalizedOffer::from($resourceAttributes['personalized_offer']) : null,
        isset($resourceAttributes['plan']) ? Plan::from($resourceAttributes['plan']) : null,
        isset($resourceAttributes['portal_session']) ? PortalSession::from($resourceAttributes['portal_session']) : null,
        isset($resourceAttributes['preference']) ? Preference::from($resourceAttributes['preference']) : null,
        isset($resourceAttributes['preference_definition']) ? PreferenceDefinition::from($resourceAttributes['preference_definition']) : null,
        isset($resourceAttributes['preference_variant']) ? PreferenceVariant::from($resourceAttributes['preference_variant']) : null,
        isset($resourceAttributes['price_ramp']) ? PriceRamp::from($resourceAttributes['price_ramp']) : null,
        isset($resourceAttributes['price_variant']) ? PriceVariant::from($resourceAttributes['price_variant']) : null,
        isset($resourceAttributes['pricing_page_session']) ? PricingPageSession::from($resourceAttributes['pricing_page_session']) : null,
        isset($resourceAttributes['private_note']) ? PrivateNote::from($resourceAttributes['private_note']) : null,
        isset($resourceAttributes['promotional_credit']) ? PromotionalCredit::from($resourceAttributes['promotional_credit']) : null,
        isset($resourceAttributes['promotional_grant']) ? PromotionalGrant::from($resourceAttributes['promotional_grant']) : null,
        isset($resourceAttributes['purchase']) ? Purchase::from($resourceAttributes['purchase']) : null,
        isset($resourceAttributes['quote']) ? Quote::from($resourceAttributes['quote']) : null,
        isset($resourceAttributes['quote_entitlement']) ? QuoteEntitlement::from($resourceAttributes['quote_entitlement']) : null,
        isset($resourceAttributes['quote_line_group']) ? QuoteLineGroup::from($resourceAttributes['quote_line_group']) : null,
        isset($resourceAttributes['quoted_charge']) ? QuotedCharge::from($resourceAttributes['quoted_charge']) : null,
        isset($resourceAttributes['quoted_delta_ramp']) ? QuotedDeltaRamp::from($resourceAttributes['quoted_delta_ramp']) : null,
        isset($resourceAttributes['quoted_ramp']) ? QuotedRamp::from($resourceAttributes['quoted_ramp']) : null,
        isset($resourceAttributes['quoted_subscription']) ? QuotedSubscription::from($resourceAttributes['quoted_subscription']) : null,
        isset($resourceAttributes['ramp']) ? Ramp::from($resourceAttributes['ramp']) : null,
        isset($resourceAttributes['ramp_interval']) ? RampInterval::from($resourceAttributes['ramp_interval']) : null,
        isset($resourceAttributes['recorded_purchase']) ? RecordedPurchase::from($resourceAttributes['recorded_purchase']) : null,
        isset($resourceAttributes['resource_migration']) ? ResourceMigration::from($resourceAttributes['resource_migration']) : null,
        isset($resourceAttributes['retry_segment']) ? RetrySegment::from($resourceAttributes['retry_segment']) : null,
        isset($resourceAttributes['rule']) ? Rule::from($resourceAttributes['rule']) : null,
        isset($resourceAttributes['site_migration_detail']) ? SiteMigrationDetail::from($resourceAttributes['site_migration_detail']) : null,
        isset($resourceAttributes['subscription']) ? Subscription::from($resourceAttributes['subscription']) : null,
        isset($resourceAttributes['subscription_credit_rate']) ? SubscriptionCreditRate::from($resourceAttributes['subscription_credit_rate']) : null,
        isset($resourceAttributes['subscription_entitlement']) ? SubscriptionEntitlement::from($resourceAttributes['subscription_entitlement']) : null,
        isset($resourceAttributes['subscription_entitlements_created_detail']) ? SubscriptionEntitlementsCreatedDetail::from($resourceAttributes['subscription_entitlements_created_detail']) : null,
        isset($resourceAttributes['subscription_entitlements_updated_detail']) ? SubscriptionEntitlementsUpdatedDetail::from($resourceAttributes['subscription_entitlements_updated_detail']) : null,
        isset($resourceAttributes['subscription_estimate']) ? SubscriptionEstimate::from($resourceAttributes['subscription_estimate']) : null,
        isset($resourceAttributes['tax_withheld']) ? TaxWithheld::from($resourceAttributes['tax_withheld']) : null,
        isset($resourceAttributes['third_party_payment_method']) ? ThirdPartyPaymentMethod::from($resourceAttributes['third_party_payment_method']) : null,
        isset($resourceAttributes['time_machine']) ? TimeMachine::from($resourceAttributes['time_machine']) : null,
        isset($resourceAttributes['token']) ? Token::from($resourceAttributes['token']) : null,
        isset($resourceAttributes['transaction']) ? Transaction::from($resourceAttributes['transaction']) : null,
        isset($resourceAttributes['unbilled_charge']) ? UnbilledCharge::from($resourceAttributes['unbilled_charge']) : null,
        isset($resourceAttributes['usage']) ? Usage::from($resourceAttributes['usage']) : null,
        isset($resourceAttributes['usage_charge']) ? UsageCharge::from($resourceAttributes['usage_charge']) : null,
        isset($resourceAttributes['usage_event']) ? UsageEvent::from($resourceAttributes['usage_event']) : null,
        isset($resourceAttributes['usage_file']) ? UsageFile::from($resourceAttributes['usage_file']) : null,
        isset($resourceAttributes['usage_summary']) ? UsageSummary::from($resourceAttributes['usage_summary']) : null,
        isset($resourceAttributes['value_schema']) ? ValueSchema::from($resourceAttributes['value_schema']) : null,
        isset($resourceAttributes['vaulted_payment_method']) ? VaultedPaymentMethod::from($resourceAttributes['vaulted_payment_method']) : null,
        isset($resourceAttributes['virtual_bank_account']) ? VirtualBankAccount::from($resourceAttributes['virtual_bank_account']) : null,
        isset($resourceAttributes['webhook_endpoint']) ? WebhookEndpoint::from($resourceAttributes['webhook_endpoint']) : null,
        
          
        );
       
        return $returnData;
    }

    public function toArray(): array
    {
        
        $data = array_filter([
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        ], function ($value) {
            return $value !== null;
        });

        
        if($this->addon instanceof Addon){
            $data['addon'] = $this->addon->toArray();
        }
        if($this->address instanceof Address){
            $data['address'] = $this->address->toArray();
        }
        if($this->advanceinvoiceschedule instanceof AdvanceInvoiceSchedule){
            $data['advance_invoice_schedule'] = $this->advanceinvoiceschedule->toArray();
        }
        if($this->alert instanceof Alert){
            $data['alert'] = $this->alert->toArray();
        }
        if($this->alertstatus instanceof AlertStatus){
            $data['alert_status'] = $this->alertstatus->toArray();
        }
        if($this->allowedvalue instanceof AllowedValue){
            $data['allowed_value'] = $this->allowedvalue->toArray();
        }
        if($this->applicability instanceof Applicability){
            $data['applicability'] = $this->applicability->toArray();
        }
        if($this->appliedrule instanceof AppliedRule){
            $data['applied_rule'] = $this->appliedrule->toArray();
        }
        if($this->applyrule instanceof ApplyRule){
            $data['apply_rule'] = $this->applyrule->toArray();
        }
        if($this->asyncresponse instanceof AsyncResponse){
            $data['async_response'] = $this->asyncresponse->toArray();
        }
        if($this->asyncresponselist instanceof AsyncResponseList){
            $data['async_response_list'] = $this->asyncresponselist->toArray();
        }
        if($this->attacheditem instanceof AttachedItem){
            $data['attached_item'] = $this->attacheditem->toArray();
        }
        if($this->attribute instanceof Attribute){
            $data['attribute'] = $this->attribute->toArray();
        }
        if($this->billingconfiguration instanceof BillingConfiguration){
            $data['billing_configuration'] = $this->billingconfiguration->toArray();
        }
        if($this->billinglineitem instanceof BillingLineItem){
            $data['billing_line_item'] = $this->billinglineitem->toArray();
        }
        if($this->billingmetadata instanceof BillingMetadata){
            $data['billing_metadata'] = $this->billingmetadata->toArray();
        }
        if($this->brand instanceof Brand){
            $data['brand'] = $this->brand->toArray();
        }
        if($this->businessentity instanceof BusinessEntity){
            $data['business_entity'] = $this->businessentity->toArray();
        }
        if($this->businessentitytransfer instanceof BusinessEntityTransfer){
            $data['business_entity_transfer'] = $this->businessentitytransfer->toArray();
        }
        if($this->businessrule instanceof BusinessRule){
            $data['business_rule'] = $this->businessrule->toArray();
        }
        if($this->businessruleset instanceof BusinessRuleset){
            $data['business_ruleset'] = $this->businessruleset->toArray();
        }
        if($this->businessrulesetrule instanceof BusinessRulesetRule){
            $data['business_ruleset_rule'] = $this->businessrulesetrule->toArray();
        }
        if($this->card instanceof Card){
            $data['card'] = $this->card->toArray();
        }
        if($this->citation instanceof Citation){
            $data['citation'] = $this->citation->toArray();
        }
        if($this->collectionsdispute instanceof CollectionsDispute){
            $data['collections_dispute'] = $this->collectionsdispute->toArray();
        }
        if($this->collectionspaymentpromise instanceof CollectionsPaymentPromise){
            $data['collections_payment_promise'] = $this->collectionspaymentpromise->toArray();
        }
        if($this->collectionsremindersequence instanceof CollectionsReminderSequence){
            $data['collections_reminder_sequence'] = $this->collectionsremindersequence->toArray();
        }
        if($this->columndefinition instanceof ColumnDefinition){
            $data['column_definition'] = $this->columndefinition->toArray();
        }
        if($this->comment instanceof Comment){
            $data['comment'] = $this->comment->toArray();
        }
        if($this->configuration instanceof Configuration){
            $data['configuration'] = $this->configuration->toArray();
        }
        if($this->contact instanceof Contact){
            $data['contact'] = $this->contact->toArray();
        }
        if($this->contractterm instanceof ContractTerm){
            $data['contract_term'] = $this->contractterm->toArray();
        }
        if($this->coupon instanceof Coupon){
            $data['coupon'] = $this->coupon->toArray();
        }
        if($this->couponcode instanceof CouponCode){
            $data['coupon_code'] = $this->couponcode->toArray();
        }
        if($this->couponset instanceof CouponSet){
            $data['coupon_set'] = $this->couponset->toArray();
        }
        if($this->cpqquotesignature instanceof CpqQuoteSignature){
            $data['cpq_quote_signature'] = $this->cpqquotesignature->toArray();
        }
        if($this->creditnote instanceof CreditNote){
            $data['credit_note'] = $this->creditnote->toArray();
        }
        if($this->creditnoteestimate instanceof CreditNoteEstimate){
            $data['credit_note_estimate'] = $this->creditnoteestimate->toArray();
        }
        if($this->creditrate instanceof CreditRate){
            $data['credit_rate'] = $this->creditrate->toArray();
        }
        if($this->creditrateoverride instanceof CreditRateOverride){
            $data['credit_rate_override'] = $this->creditrateoverride->toArray();
        }
        if($this->creditunit instanceof CreditUnit){
            $data['credit_unit'] = $this->creditunit->toArray();
        }
        if($this->criteriaschema instanceof CriteriaSchema){
            $data['criteria_schema'] = $this->criteriaschema->toArray();
        }
        if($this->criteriavalueschema instanceof CriteriaValueSchema){
            $data['criteria_value_schema'] = $this->criteriavalueschema->toArray();
        }
        if($this->currency instanceof Currency){
            $data['currency'] = $this->currency->toArray();
        }
        if($this->customdata instanceof CustomData){
            $data['custom_data'] = $this->customdata->toArray();
        }
        if($this->customdataschema instanceof CustomDataSchema){
            $data['custom_data_schema'] = $this->customdataschema->toArray();
        }
        if($this->customer instanceof Customer){
            $data['customer'] = $this->customer->toArray();
        }
        if($this->customerentitlement instanceof CustomerEntitlement){
            $data['customer_entitlement'] = $this->customerentitlement->toArray();
        }
        if($this->differentialprice instanceof DifferentialPrice){
            $data['differential_price'] = $this->differentialprice->toArray();
        }
        if($this->discount instanceof Discount){
            $data['discount'] = $this->discount->toArray();
        }
        if($this->dispute instanceof Dispute){
            $data['dispute'] = $this->dispute->toArray();
        }
        if($this->download instanceof Download){
            $data['download'] = $this->download->toArray();
        }
        if($this->draftrequest instanceof DraftRequest){
            $data['draft_request'] = $this->draftrequest->toArray();
        }
        if($this->einvoice instanceof Einvoice){
            $data['einvoice'] = $this->einvoice->toArray();
        }
        if($this->emailattachment instanceof EmailAttachment){
            $data['email_attachment'] = $this->emailattachment->toArray();
        }
        if($this->emailconversation instanceof EmailConversation){
            $data['email_conversation'] = $this->emailconversation->toArray();
        }
        if($this->emaillog instanceof EmailLog){
            $data['email_log'] = $this->emaillog->toArray();
        }
        if($this->emailmessage instanceof EmailMessage){
            $data['email_message'] = $this->emailmessage->toArray();
        }
        if($this->entitlement instanceof Entitlement){
            $data['entitlement'] = $this->entitlement->toArray();
        }
        if($this->entitlementoverride instanceof EntitlementOverride){
            $data['entitlement_override'] = $this->entitlementoverride->toArray();
        }
        if($this->estimate instanceof Estimate){
            $data['estimate'] = $this->estimate->toArray();
        }
        if($this->event instanceof Event){
            $data['event'] = $this->event->toArray();
        }
        if($this->execution instanceof Execution){
            $data['execution'] = $this->execution->toArray();
        }
        if($this->export instanceof Export){
            $data['export'] = $this->export->toArray();
        }
        if($this->feature instanceof Feature){
            $data['feature'] = $this->feature->toArray();
        }
        if($this->filtercondition instanceof FilterCondition){
            $data['filter_condition'] = $this->filtercondition->toArray();
        }
        if($this->gatewayerrordetail instanceof GatewayErrorDetail){
            $data['gateway_error_detail'] = $this->gatewayerrordetail->toArray();
        }
        if($this->gatewaypaymentmethodtoken instanceof GatewayPaymentMethodToken){
            $data['gateway_payment_method_token'] = $this->gatewaypaymentmethodtoken->toArray();
        }
        if($this->gatewayrequestlog instanceof GatewayRequestLog){
            $data['gateway_request_log'] = $this->gatewayrequestlog->toArray();
        }
        if($this->gatewaywebhooklog instanceof GatewayWebhookLog){
            $data['gateway_webhook_log'] = $this->gatewaywebhooklog->toArray();
        }
        if($this->gift instanceof Gift){
            $data['gift'] = $this->gift->toArray();
        }
        if($this->grantblock instanceof GrantBlock){
            $data['grant_block'] = $this->grantblock->toArray();
        }
        if($this->groupbyattribute instanceof GroupByAttribute){
            $data['group_by_attribute'] = $this->groupbyattribute->toArray();
        }
        if($this->groupbyrecommendation instanceof GroupByRecommendation){
            $data['group_by_recommendation'] = $this->groupbyrecommendation->toArray();
        }
        if($this->hierarchy instanceof Hierarchy){
            $data['hierarchy'] = $this->hierarchy->toArray();
        }
        if($this->hostedpage instanceof HostedPage){
            $data['hosted_page'] = $this->hostedpage->toArray();
        }
        if($this->impactedcustomer instanceof ImpactedCustomer){
            $data['impacted_customer'] = $this->impactedcustomer->toArray();
        }
        if($this->impacteditem instanceof ImpactedItem){
            $data['impacted_item'] = $this->impacteditem->toArray();
        }
        if($this->impacteditemprice instanceof ImpactedItemPrice){
            $data['impacted_item_price'] = $this->impacteditemprice->toArray();
        }
        if($this->impactedsubscription instanceof ImpactedSubscription){
            $data['impacted_subscription'] = $this->impactedsubscription->toArray();
        }
        if($this->inappsubscription instanceof InAppSubscription){
            $data['in_app_subscription'] = $this->inappsubscription->toArray();
        }
        if($this->invoice instanceof Invoice){
            $data['invoice'] = $this->invoice->toArray();
        }
        if($this->invoiceestimate instanceof InvoiceEstimate){
            $data['invoice_estimate'] = $this->invoiceestimate->toArray();
        }
        if($this->invoiceretrycontext instanceof InvoiceRetryContext){
            $data['invoice_retry_context'] = $this->invoiceretrycontext->toArray();
        }
        if($this->item instanceof Item){
            $data['item'] = $this->item->toArray();
        }
        if($this->itementitlement instanceof ItemEntitlement){
            $data['item_entitlement'] = $this->itementitlement->toArray();
        }
        if($this->itemfamily instanceof ItemFamily){
            $data['item_family'] = $this->itemfamily->toArray();
        }
        if($this->itemprice instanceof ItemPrice){
            $data['item_price'] = $this->itemprice->toArray();
        }
        if($this->ledgeraccountbalance instanceof LedgerAccountBalance){
            $data['ledger_account_balance'] = $this->ledgeraccountbalance->toArray();
        }
        if($this->ledgerentry instanceof LedgerEntry){
            $data['ledger_entry'] = $this->ledgerentry->toArray();
        }
        if($this->ledgeroperation instanceof LedgerOperation){
            $data['ledger_operation'] = $this->ledgeroperation->toArray();
        }
        if($this->metadata instanceof Metadata){
            $data['metadata'] = $this->metadata->toArray();
        }
        if($this->meter instanceof Meter){
            $data['meter'] = $this->meter->toArray();
        }
        if($this->meterconfiguration instanceof MeterConfiguration){
            $data['meter_configuration'] = $this->meterconfiguration->toArray();
        }
        if($this->meteredfeature instanceof MeteredFeature){
            $data['metered_feature'] = $this->meteredfeature->toArray();
        }
        if($this->nonsubscription instanceof NonSubscription){
            $data['non_subscription'] = $this->nonsubscription->toArray();
        }
        if($this->offerevent instanceof OfferEvent){
            $data['offer_event'] = $this->offerevent->toArray();
        }
        if($this->offerfulfillment instanceof OfferFulfillment){
            $data['offer_fulfillment'] = $this->offerfulfillment->toArray();
        }
        if($this->omnichannelonetimeorder instanceof OmnichannelOneTimeOrder){
            $data['omnichannel_one_time_order'] = $this->omnichannelonetimeorder->toArray();
        }
        if($this->omnichannelonetimeorderitem instanceof OmnichannelOneTimeOrderItem){
            $data['omnichannel_one_time_order_item'] = $this->omnichannelonetimeorderitem->toArray();
        }
        if($this->omnichannelsubscription instanceof OmnichannelSubscription){
            $data['omnichannel_subscription'] = $this->omnichannelsubscription->toArray();
        }
        if($this->omnichannelsubscriptionitem instanceof OmnichannelSubscriptionItem){
            $data['omnichannel_subscription_item'] = $this->omnichannelsubscriptionitem->toArray();
        }
        if($this->omnichannelsubscriptionitemmetric instanceof OmnichannelSubscriptionItemMetric){
            $data['omnichannel_subscription_item_metric'] = $this->omnichannelsubscriptionitemmetric->toArray();
        }
        if($this->omnichannelsubscriptionitemoffer instanceof OmnichannelSubscriptionItemOffer){
            $data['omnichannel_subscription_item_offer'] = $this->omnichannelsubscriptionitemoffer->toArray();
        }
        if($this->omnichannelsubscriptionitemscheduledchange instanceof OmnichannelSubscriptionItemScheduledChange){
            $data['omnichannel_subscription_item_scheduled_change'] = $this->omnichannelsubscriptionitemscheduledchange->toArray();
        }
        if($this->omnichanneltransaction instanceof OmnichannelTransaction){
            $data['omnichannel_transaction'] = $this->omnichanneltransaction->toArray();
        }
        if($this->order instanceof Order){
            $data['order'] = $this->order->toArray();
        }
        if($this->organizationdetail instanceof OrganizationDetail){
            $data['organization_detail'] = $this->organizationdetail->toArray();
        }
        if($this->paymentintent instanceof PaymentIntent){
            $data['payment_intent'] = $this->paymentintent->toArray();
        }
        if($this->paymentreferencenumber instanceof PaymentReferenceNumber){
            $data['payment_reference_number'] = $this->paymentreferencenumber->toArray();
        }
        if($this->paymentschedule instanceof PaymentSchedule){
            $data['payment_schedule'] = $this->paymentschedule->toArray();
        }
        if($this->paymentscheduleestimate instanceof PaymentScheduleEstimate){
            $data['payment_schedule_estimate'] = $this->paymentscheduleestimate->toArray();
        }
        if($this->paymentschedulescheme instanceof PaymentScheduleScheme){
            $data['payment_schedule_scheme'] = $this->paymentschedulescheme->toArray();
        }
        if($this->paymentsource instanceof PaymentSource){
            $data['payment_source'] = $this->paymentsource->toArray();
        }
        if($this->paymentvoucher instanceof PaymentVoucher){
            $data['payment_voucher'] = $this->paymentvoucher->toArray();
        }
        if($this->personalizedoffer instanceof PersonalizedOffer){
            $data['personalized_offer'] = $this->personalizedoffer->toArray();
        }
        if($this->plan instanceof Plan){
            $data['plan'] = $this->plan->toArray();
        }
        if($this->portalsession instanceof PortalSession){
            $data['portal_session'] = $this->portalsession->toArray();
        }
        if($this->preference instanceof Preference){
            $data['preference'] = $this->preference->toArray();
        }
        if($this->preferencedefinition instanceof PreferenceDefinition){
            $data['preference_definition'] = $this->preferencedefinition->toArray();
        }
        if($this->preferencevariant instanceof PreferenceVariant){
            $data['preference_variant'] = $this->preferencevariant->toArray();
        }
        if($this->priceramp instanceof PriceRamp){
            $data['price_ramp'] = $this->priceramp->toArray();
        }
        if($this->pricevariant instanceof PriceVariant){
            $data['price_variant'] = $this->pricevariant->toArray();
        }
        if($this->pricingpagesession instanceof PricingPageSession){
            $data['pricing_page_session'] = $this->pricingpagesession->toArray();
        }
        if($this->privatenote instanceof PrivateNote){
            $data['private_note'] = $this->privatenote->toArray();
        }
        if($this->promotionalcredit instanceof PromotionalCredit){
            $data['promotional_credit'] = $this->promotionalcredit->toArray();
        }
        if($this->promotionalgrant instanceof PromotionalGrant){
            $data['promotional_grant'] = $this->promotionalgrant->toArray();
        }
        if($this->purchase instanceof Purchase){
            $data['purchase'] = $this->purchase->toArray();
        }
        if($this->quote instanceof Quote){
            $data['quote'] = $this->quote->toArray();
        }
        if($this->quoteentitlement instanceof QuoteEntitlement){
            $data['quote_entitlement'] = $this->quoteentitlement->toArray();
        }
        if($this->quotelinegroup instanceof QuoteLineGroup){
            $data['quote_line_group'] = $this->quotelinegroup->toArray();
        }
        if($this->quotedcharge instanceof QuotedCharge){
            $data['quoted_charge'] = $this->quotedcharge->toArray();
        }
        if($this->quoteddeltaramp instanceof QuotedDeltaRamp){
            $data['quoted_delta_ramp'] = $this->quoteddeltaramp->toArray();
        }
        if($this->quotedramp instanceof QuotedRamp){
            $data['quoted_ramp'] = $this->quotedramp->toArray();
        }
        if($this->quotedsubscription instanceof QuotedSubscription){
            $data['quoted_subscription'] = $this->quotedsubscription->toArray();
        }
        if($this->ramp instanceof Ramp){
            $data['ramp'] = $this->ramp->toArray();
        }
        if($this->rampinterval instanceof RampInterval){
            $data['ramp_interval'] = $this->rampinterval->toArray();
        }
        if($this->recordedpurchase instanceof RecordedPurchase){
            $data['recorded_purchase'] = $this->recordedpurchase->toArray();
        }
        if($this->resourcemigration instanceof ResourceMigration){
            $data['resource_migration'] = $this->resourcemigration->toArray();
        }
        if($this->retrysegment instanceof RetrySegment){
            $data['retry_segment'] = $this->retrysegment->toArray();
        }
        if($this->rule instanceof Rule){
            $data['rule'] = $this->rule->toArray();
        }
        if($this->sitemigrationdetail instanceof SiteMigrationDetail){
            $data['site_migration_detail'] = $this->sitemigrationdetail->toArray();
        }
        if($this->subscription instanceof Subscription){
            $data['subscription'] = $this->subscription->toArray();
        }
        if($this->subscriptioncreditrate instanceof SubscriptionCreditRate){
            $data['subscription_credit_rate'] = $this->subscriptioncreditrate->toArray();
        }
        if($this->subscriptionentitlement instanceof SubscriptionEntitlement){
            $data['subscription_entitlement'] = $this->subscriptionentitlement->toArray();
        }
        if($this->subscriptionentitlementscreateddetail instanceof SubscriptionEntitlementsCreatedDetail){
            $data['subscription_entitlements_created_detail'] = $this->subscriptionentitlementscreateddetail->toArray();
        }
        if($this->subscriptionentitlementsupdateddetail instanceof SubscriptionEntitlementsUpdatedDetail){
            $data['subscription_entitlements_updated_detail'] = $this->subscriptionentitlementsupdateddetail->toArray();
        }
        if($this->subscriptionestimate instanceof SubscriptionEstimate){
            $data['subscription_estimate'] = $this->subscriptionestimate->toArray();
        }
        if($this->taxwithheld instanceof TaxWithheld){
            $data['tax_withheld'] = $this->taxwithheld->toArray();
        }
        if($this->thirdpartypaymentmethod instanceof ThirdPartyPaymentMethod){
            $data['third_party_payment_method'] = $this->thirdpartypaymentmethod->toArray();
        }
        if($this->timemachine instanceof TimeMachine){
            $data['time_machine'] = $this->timemachine->toArray();
        }
        if($this->token instanceof Token){
            $data['token'] = $this->token->toArray();
        }
        if($this->transaction instanceof Transaction){
            $data['transaction'] = $this->transaction->toArray();
        }
        if($this->unbilledcharge instanceof UnbilledCharge){
            $data['unbilled_charge'] = $this->unbilledcharge->toArray();
        }
        if($this->usage instanceof Usage){
            $data['usage'] = $this->usage->toArray();
        }
        if($this->usagecharge instanceof UsageCharge){
            $data['usage_charge'] = $this->usagecharge->toArray();
        }
        if($this->usageevent instanceof UsageEvent){
            $data['usage_event'] = $this->usageevent->toArray();
        }
        if($this->usagefile instanceof UsageFile){
            $data['usage_file'] = $this->usagefile->toArray();
        }
        if($this->usagesummary instanceof UsageSummary){
            $data['usage_summary'] = $this->usagesummary->toArray();
        }
        if($this->valueschema instanceof ValueSchema){
            $data['value_schema'] = $this->valueschema->toArray();
        }
        if($this->vaultedpaymentmethod instanceof VaultedPaymentMethod){
            $data['vaulted_payment_method'] = $this->vaultedpaymentmethod->toArray();
        }
        if($this->virtualbankaccount instanceof VirtualBankAccount){
            $data['virtual_bank_account'] = $this->virtualbankaccount->toArray();
        }
        if($this->webhookendpoint instanceof WebhookEndpoint){
            $data['webhook_endpoint'] = $this->webhookendpoint->toArray();
        }
        

        
        return $data;
    }
}
?>