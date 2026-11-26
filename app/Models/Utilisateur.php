<?php

namespace App\Models;

// تم استبدال Model بـ Authenticatable لأن هذا الجدول يُستخدم لتسجيل الدخول (Auth)
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\DB;
use App\Traits\LogsActivity;

class Utilisateur extends Authenticatable
{
    use LogsActivity;
  
    protected $table = 'Utilisateur';

    protected $fillable = [
        'person_id',
        'profile_id', // 1. أضفنا الحقل الجديد هنا لتجنب خطأ MassAssignment
        'username',
        'password_hash',
        'actif',
        'dernier_login'
    ];

    protected $hidden = [
        'password_hash'
    ];

    /**
     * In-memory per-request cache of permissions for this user's profile.
     *
     * @var array<string, array<string, bool>>|null
     */
    private ?array $cachedPermissions = null;

    /**
     * تحديد العلاقة العكسية مع جدول الشخص بشكل صريح لـ SQL Server
     */
    public function person()
    {
        return $this->belongsTo(Person::class, 'person_id');
    }

    /**
     * 2. علاقة المستخدم مع البروفايل التقني (Profile)
     */
    public function profile()
    {
        return $this->belongsTo(Profile::class, 'profile_id');
    }

    /**
     * 3. دالة فحص الصلاحية المعتمدة على الصفحة والعملية معاً لقراءة الجدول الوسيط الثلاثي
     */
    public function canAccess($pageCode, $actionCode)
    {
        // إذا لم يكن للمستخدم بروفايل أو كان البروفايل معطلاً، ارفض الدخول فوراً
        if (!$this->profile_id || !$this->profile || !$this->profile->actif) {
            return false;
        }

        // Load all permissions for this profile once per HTTP request
        if ($this->cachedPermissions === null) {
            $rows = DB::table('profile_page_action')
                ->join('SystemPage', 'profile_page_action.page_id', '=', 'SystemPage.id')
                ->join('SystemAction', 'profile_page_action.action_id', '=', 'SystemAction.id')
                ->where('profile_page_action.profile_id', $this->profile_id)
                ->select('SystemPage.code as page_code', 'SystemAction.code as action_code')
                ->get();

            $this->cachedPermissions = [];
            foreach ($rows as $row) {
                $page = strtolower((string) $row->page_code);
                $action = strtolower((string) $row->action_code);
                $this->cachedPermissions[$page][$action] = true;
            }
        }

        // دعم أسماء العمليات القياسية والسابقة في قاعدة البيانات (Smart Aliases)
        $actionAliases = [
            'validate'  => ['validate', 'validatee'],
            'validatee' => ['validate', 'validatee'],
            'cancel'    => ['cancel', 'annuler'],
            'annuler'   => ['cancel', 'annuler'],
            'exporter'  => ['exporter', 'imprimer'],
            'imprimer'  => ['exporter', 'imprimer'],
        ];

        $normalizedPage = strtolower((string) $pageCode);
        $normalizedAction = strtolower((string) $actionCode);
        $actions = $actionAliases[$normalizedAction] ?? [$normalizedAction];

        foreach ($actions as $action) {
            if (!empty($this->cachedPermissions[$normalizedPage][$action])) {
                return true;
            }
        }

        return false;
    }

    public function getAuthPassword()
{
    return $this->password_hash;
}


public function getNameAttribute()
    {
        if ($this->person) {
            $fullName = trim(($this->person->nom ?? '') . ' ' . ($this->person->prenom ?? ''));
            return $fullName !== '' ? $fullName : $this->username;
        }
        return $this->username;
    }

    /**
     * 4. Accessor لجلب اسم الدور/البروفايل مباشرة عبر $user->role_name
     */
    public function getRoleNameAttribute()
    {
        // 1. إذا كانت العلاقة مباشرة مع Role
        if ($this->relationLoaded('role') && $this->role) {
            return $this->role->nom;
        }
    
        // 2. إذا كان الدور مرتبطاً بجدول Person
        if ($this->person && $this->person->role) {
            return $this->person->role->nom;
        }
    
        // 3. إذا كان مرتبطاً بـ Profile
        if ($this->profile) {
            return $this->profile->nom ?? $this->profile->nom_profile ?? $this->profile->libelle;
        }
    
        return 'Utilisateur';
    }
}